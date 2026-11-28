<?php

namespace App\Services;

use App\Enums\DeliveryType;
use App\Enums\DriverStatus;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentRecordStatus;
use App\Models\Driver;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class OrderWorkflowService
{
    private const MAX_PROOF_BYTES = 5242880;

    public function __construct(
        private readonly NotificationService $notifications
    ) {}

    public function accept(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $locked = Order::with('payment')->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->order_status !== OrderStatus::New->value) {
                throw ValidationException::withMessages([
                    'order' => 'Only new orders can be accepted.',
                ]);
            }

            $locked->update([
                'payment_status' => OrderPaymentStatus::Verified->value,
                'order_status' => OrderStatus::Preparing->value,
            ]);

            $locked->payment?->update([
                'status' => PaymentRecordStatus::Verified->value,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function reject(Order $order, array $validated, ?UploadedFile $refundImage = null): string
    {
        $rejectionType = ($validated['rejection_type'] ?? 'full') === 'fake' ? 'fake' : 'full';
        $refundPath = null;

        try {
            $updated = DB::transaction(function () use ($order, $validated, $rejectionType, $refundImage, &$refundPath): Order {
                $locked = Order::with(['payment', 'customer'])->whereKey($order->id)->lockForUpdate()->firstOrFail();

                if ($locked->order_status !== OrderStatus::New->value) {
                    throw ValidationException::withMessages([
                        'order' => 'Only new orders can be rejected.',
                    ]);
                }

                if ($rejectionType === 'fake') {
                    $locked->update([
                        'order_status' => OrderStatus::Rejected->value,
                        'payment_status' => OrderPaymentStatus::FraudDenied->value,
                        'rejection_reason' => 'We cannot verify your GCash reference number. Please try ordering again with a valid payment.',
                    ]);

                    $locked->payment?->update([
                        'status' => PaymentRecordStatus::Rejected->value,
                        'rejection_reason' => 'Fake / Unverified GCash Reference Code',
                    ]);

                    return $locked;
                }

                if (! $refundImage) {
                    throw ValidationException::withMessages([
                        'refund_receipt_image' => 'Refund receipt image is required.',
                    ]);
                }

                $refundPath = $refundImage->store('refunds', 'public');

                $locked->update([
                    'order_status' => OrderStatus::Rejected->value,
                    'payment_status' => OrderPaymentStatus::Refunded->value,
                    'rejection_reason' => 'We are sorry, but our kitchen is already full for this date. We sent your GCash refund back.',
                    'refund_reference_number' => trim((string) $validated['refund_reference_number']),
                    'refund_receipt_image' => $refundPath,
                ]);

                $locked->payment?->update([
                    'status' => PaymentRecordStatus::Refunded->value,
                    'rejection_reason' => 'Event Date Fully Booked - Refund Processed',
                ]);

                return $locked;
            });
        } catch (\Throwable $e) {
            if ($refundPath !== null) {
                Storage::disk('public')->delete($refundPath);
            }

            throw $e;
        }

        if ($rejectionType === 'fake') {
            $this->notifications->sendOrderRejectedFake($updated);
        } else {
            $this->notifications->sendOrderRejectedFull($updated);
        }

        return $rejectionType;
    }

    public function markReady(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->order_status !== OrderStatus::Preparing->value) {
                throw ValidationException::withMessages([
                    'order' => 'Only preparing orders can be marked ready.',
                ]);
            }

            $locked->update([
                'order_status' => OrderStatus::Ready->value,
            ]);
        });
    }

    public function assignDriver(Order $order, int $driverId): void
    {
        DB::transaction(function () use ($order, $driverId): void {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->delivery_type !== DeliveryType::Delivery->value) {
                throw ValidationException::withMessages([
                    'order' => 'Drivers can only be assigned to delivery orders.',
                ]);
            }

            if (! in_array($locked->order_status, [OrderStatus::Preparing->value, OrderStatus::Ready->value], true)) {
                throw ValidationException::withMessages([
                    'order' => 'Drivers can only be assigned while the order is preparing or ready.',
                ]);
            }

            $newDriver = Driver::whereKey($driverId)->lockForUpdate()->firstOrFail();

            if ($newDriver->status === DriverStatus::Inactive->value) {
                throw ValidationException::withMessages([
                    'driver_id' => 'Cannot assign an off-duty driver.',
                ]);
            }

            $previousDriverId = $locked->driver_id;

            $locked->update([
                'driver_id' => $newDriver->id,
                'assigned_at' => now(),
            ]);

            $newDriver->update([
                'status' => DriverStatus::OnDelivery->value,
            ]);

            if ($previousDriverId && $previousDriverId !== $newDriver->id) {
                $this->releaseDriverIfIdle($previousDriverId, $locked->id);
            }
        });
    }

    public function startDelivery(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (
                $locked->order_status !== OrderStatus::Ready->value
                || $locked->delivery_type !== DeliveryType::Delivery->value
                || $locked->driver_id === null
            ) {
                throw ValidationException::withMessages([
                    'order' => 'Order must be ready with an assigned driver to start delivery.',
                ]);
            }

            $driver = Driver::whereKey($locked->driver_id)->lockForUpdate()->firstOrFail();

            $locked->update([
                'order_status' => OrderStatus::Delivery->value,
            ]);

            $driver->update([
                'status' => DriverStatus::OnDelivery->value,
            ]);
        });
    }

    public function completeByAdmin(Order $order): void
    {
        $completed = DB::transaction(function () use ($order): Order {
            $locked = Order::with(['customer', 'driver.user'])->whereKey($order->id)->lockForUpdate()->firstOrFail();

            $canCompletePickup = $locked->delivery_type === DeliveryType::Pickup->value
                && $locked->order_status === OrderStatus::Ready->value;
            $canCompleteDelivery = $locked->order_status === OrderStatus::Delivery->value;

            if (! $canCompletePickup && ! $canCompleteDelivery) {
                throw ValidationException::withMessages([
                    'order' => 'Order cannot be completed from its current state.',
                ]);
            }

            $locked->update([
                'order_status' => OrderStatus::Completed->value,
            ]);

            if ($locked->driver_id) {
                $this->releaseDriverIfIdle($locked->driver_id, $locked->id);
            }

            return $locked;
        });

        if ($completed->delivery_type === DeliveryType::Delivery->value) {
            $this->notifications->sendDeliveryCompletedAlerts($completed);
        } else {
            $this->notifications->sendCustomerCompleted($completed);
        }
    }

    public function completeByDriver(Driver $driver, Order $order, string $compressedPhoto): void
    {
        if ($order->driver_id !== $driver->id) {
            abort(403, 'Unauthorized delivery action.');
        }

        [$binary, $extension] = $this->decodeAndValidateProofPhoto($compressedPhoto);
        $imagePath = null;

        try {
            $completed = DB::transaction(function () use ($driver, $order, $binary, $extension, &$imagePath): Order {
                $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

                if ($locked->driver_id !== $driver->id) {
                    abort(403, 'Unauthorized delivery action.');
                }

                if ($locked->order_status !== OrderStatus::Delivery->value) {
                    throw ValidationException::withMessages([
                        'order' => 'Only orders currently out for delivery can be completed.',
                    ]);
                }

                $imagePath = sprintf(
                    'delivery_proofs/proof_%s_%d_%s.%s',
                    $locked->tracking_number,
                    time(),
                    bin2hex(random_bytes(4)),
                    $extension
                );

                Storage::disk('public')->put($imagePath, $binary);

                $locked->update([
                    'order_status' => OrderStatus::Completed->value,
                    'delivery_receipt_image' => $imagePath,
                ]);

                $lockedDriver = Driver::whereKey($driver->id)->lockForUpdate()->firstOrFail();
                $lockedDriver->increment('daily_deliveries');
                $lockedDriver->increment('total_deliveries');

                $this->releaseDriverIfIdle($lockedDriver->id, $locked->id);

                return $locked->fresh(['customer', 'driver.user']);
            });
        } catch (\Throwable $e) {
            if ($imagePath !== null) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }

        $this->notifications->sendDeliveryCompletedAlerts($completed);
    }

    public function cancelByCustomer(User $customer, Order $order): void
    {
        if ($order->customer_id !== $customer->id) {
            abort(403, 'Unauthorized action.');
        }

        $cancelled = DB::transaction(function () use ($customer, $order): Order {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->customer_id !== $customer->id) {
                abort(403, 'Unauthorized action.');
            }

            $cancellableStatuses = [OrderStatus::New->value, OrderStatus::Preparing->value];
            $cancellablePayments = [OrderPaymentStatus::Pending->value, OrderPaymentStatus::Verified->value];

            if (
                ! in_array($locked->order_status, $cancellableStatuses, true)
                || ! in_array($locked->payment_status, $cancellablePayments, true)
            ) {
                throw ValidationException::withMessages([
                    'order' => 'This order can no longer be cancelled.',
                ]);
            }

            if ($locked->daysUntilEvent() < (int) config('ilaanju.cancellation_lock_days', 5)) {
                throw ValidationException::withMessages([
                    'order' => 'Cannot cancel within 5 days of the event.',
                ]);
            }

            $locked->update([
                'order_status' => OrderStatus::Cancelled->value,
                'payment_status' => OrderPaymentStatus::RefundPending->value,
            ]);

            return $locked;
        });

        $this->notifications->sendCancellationAlert($cancelled);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function processCustomerRefund(Order $order, array $validated, UploadedFile $refundImage): void
    {
        $refundPath = null;

        try {
            $refunded = DB::transaction(function () use ($order, $validated, $refundImage, &$refundPath): Order {
                $locked = Order::with(['payment', 'customer'])->whereKey($order->id)->lockForUpdate()->firstOrFail();

                if ($locked->payment_status !== OrderPaymentStatus::RefundPending->value) {
                    throw ValidationException::withMessages([
                        'order' => 'Order is not awaiting a refund.',
                    ]);
                }

                $refundPath = $refundImage->store('refunds', 'public');

                $locked->update([
                    'payment_status' => OrderPaymentStatus::Refunded->value,
                    'refund_reference_number' => trim((string) $validated['refund_reference_number']),
                    'refund_receipt_image' => $refundPath,
                ]);

                $locked->payment?->update([
                    'status' => PaymentRecordStatus::Refunded->value,
                ]);

                return $locked;
            });
        } catch (\Throwable $e) {
            if ($refundPath !== null) {
                Storage::disk('public')->delete($refundPath);
            }

            throw $e;
        }

        $this->notifications->sendRefundProcessed($refunded);
    }

    private function releaseDriverIfIdle(int $driverId, int $excludeOrderId): void
    {
        $remainingDeliveries = Order::where('driver_id', $driverId)
            ->where('id', '!=', $excludeOrderId)
            ->where('order_status', OrderStatus::Delivery->value)
            ->count();

        if ($remainingDeliveries === 0) {
            Driver::whereKey($driverId)
                ->where('status', '!=', DriverStatus::Inactive->value)
                ->update(['status' => DriverStatus::Available->value]);
        }
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function decodeAndValidateProofPhoto(string $compressedPhoto): array
    {
        $payload = trim($compressedPhoto);

        if (str_starts_with($payload, 'data:')) {
            if (! preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,(.+)$/is', $payload, $matches)) {
                throw ValidationException::withMessages([
                    'compressed_photo' => 'Delivery proof must be a valid JPEG, PNG, or WEBP image.',
                ]);
            }
            $payload = $matches[2];
        }

        $binary = base64_decode($payload, true);

        if ($binary === false || $binary === '') {
            throw ValidationException::withMessages([
                'compressed_photo' => 'Invalid delivery proof image payload.',
            ]);
        }

        if (strlen($binary) > self::MAX_PROOF_BYTES) {
            throw ValidationException::withMessages([
                'compressed_photo' => 'Delivery proof image must not exceed 5MB.',
            ]);
        }

        $imageInfo = @getimagesizefromstring($binary);
        $allowedTypes = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp',
        ];

        if ($imageInfo === false || ! isset($allowedTypes[$imageInfo[2]])) {
            throw ValidationException::withMessages([
                'compressed_photo' => 'Delivery proof image format must be JPEG, PNG, or WEBP.',
            ]);
        }

        return [$binary, $allowedTypes[$imageInfo[2]]];
    }
}
