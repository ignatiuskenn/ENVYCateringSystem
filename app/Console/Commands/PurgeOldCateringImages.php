<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Enums\PaymentRecordStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PurgeOldCateringImages extends Command
{
    protected $signature = 'storage:purge-old-catering-images';

    protected $description = 'Purge historical customer receipts, rider delivery proofs, and refund images past retention.';

    public function handle(): int
    {
        $retentionDays = (int) config('ilaanju.image_purge_days', 30);
        $sentinel = (string) config('ilaanju.purged_image_sentinel', 'purged_to_save_space.jpg');
        $cutoffDate = now()->subDays($retentionDays);
        $purgedFilesCount = 0;

        Payment::where('created_at', '<', $cutoffDate)
            ->whereIn('status', [
                PaymentRecordStatus::Verified->value,
                PaymentRecordStatus::Rejected->value,
                PaymentRecordStatus::Refunded->value,
            ])
            ->whereNotNull('receipt_image')
            ->where('receipt_image', '!=', '')
            ->where('receipt_image', '!=', $sentinel)
            ->chunkById(100, function ($payments) use (&$purgedFilesCount, $sentinel): void {
                foreach ($payments as $payment) {
                    $filePath = $payment->receipt_image;

                    if (str_contains($filePath, 'receipts/') && Storage::disk('public')->exists($filePath)) {
                        Storage::disk('public')->delete($filePath);
                        $purgedFilesCount++;
                    }

                    $payment->timestamps = false;
                    $payment->update(['receipt_image' => $sentinel]);
                }
            });

        Order::where('updated_at', '<', $cutoffDate)
            ->whereIn('order_status', OrderStatus::terminalValues())
            ->where(function ($query) use ($sentinel): void {
                $query->where(function ($sub) use ($sentinel): void {
                    $sub->whereNotNull('delivery_receipt_image')
                        ->where('delivery_receipt_image', '!=', $sentinel);
                })->orWhere(function ($sub) use ($sentinel): void {
                    $sub->whereNotNull('refund_receipt_image')
                        ->where('refund_receipt_image', '!=', $sentinel);
                });
            })
            ->chunkById(100, function ($orders) use (&$purgedFilesCount, $sentinel): void {
                foreach ($orders as $order) {
                    $dirty = false;

                    if ($order->delivery_receipt_image && str_contains($order->delivery_receipt_image, 'delivery_proofs/')) {
                        if (Storage::disk('public')->exists($order->delivery_receipt_image)) {
                            Storage::disk('public')->delete($order->delivery_receipt_image);
                            $purgedFilesCount++;
                        }
                        $order->delivery_receipt_image = $sentinel;
                        $dirty = true;
                    }

                    if ($order->refund_receipt_image && str_contains($order->refund_receipt_image, 'refunds/')) {
                        if (Storage::disk('public')->exists($order->refund_receipt_image)) {
                            Storage::disk('public')->delete($order->refund_receipt_image);
                            $purgedFilesCount++;
                        }
                        $order->refund_receipt_image = $sentinel;
                        $dirty = true;
                    }

                    if ($dirty) {
                        $order->timestamps = false;
                        $order->save();
                    }
                }
            });

        $this->info("Storage purge complete. Removed {$purgedFilesCount} asset files.");

        return self::SUCCESS;
    }
}
