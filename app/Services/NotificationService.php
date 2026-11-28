<?php

namespace App\Services;

use App\Mail\CustomerOrderCompleted;
use App\Mail\CustomerOrderRefunded;
use App\Mail\CustomerOrderRejected;
use App\Mail\CustomerOrderRejectedFull;
use App\Mail\DeliveryCompletionNotificationAlert;
use App\Mail\NewOrderNotificationAlert;
use App\Mail\OrderCancellationNotificationAlert;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function resolveAdminEmail(): string
    {
        $configured = trim((string) Setting::query()->value('notification_email'));

        return $configured !== ''
            ? $configured
            : (string) config('ilaanju.fallback_notification_email');
    }

    public function sendNewOrderAlert(Order $order): void
    {
        $order->loadMissing(['customer', 'items']);

        $this->dispatchMail(
            $this->resolveAdminEmail(),
            new NewOrderNotificationAlert($order),
            'new_order_alert',
            $order->id
        );
    }

    public function sendCancellationAlert(Order $order): void
    {
        $order->loadMissing(['customer', 'items']);

        $this->dispatchMail(
            $this->resolveAdminEmail(),
            new OrderCancellationNotificationAlert($order),
            'cancellation_alert',
            $order->id
        );
    }

    public function sendDeliveryCompletedAlerts(Order $order): void
    {
        $order->loadMissing(['customer', 'driver.user']);

        $this->dispatchMail(
            $this->resolveAdminEmail(),
            new DeliveryCompletionNotificationAlert($order),
            'delivery_completed_admin_alert',
            $order->id
        );

        $this->sendCustomerCompleted($order);
    }

    public function sendCustomerCompleted(Order $order): void
    {
        $order->loadMissing('customer');

        if ($order->customer?->email) {
            $this->dispatchMail(
                $order->customer->email,
                new CustomerOrderCompleted($order),
                'customer_order_completed',
                $order->id
            );
        }
    }

    public function sendOrderRejectedFake(Order $order): void
    {
        $order->loadMissing('customer');

        if ($order->customer?->email) {
            $this->dispatchMail(
                $order->customer->email,
                new CustomerOrderRejected($order),
                'customer_order_rejected_fake',
                $order->id
            );
        }
    }

    public function sendOrderRejectedFull(Order $order): void
    {
        $order->loadMissing('customer');

        if ($order->customer?->email) {
            $this->dispatchMail(
                $order->customer->email,
                new CustomerOrderRejectedFull($order),
                'customer_order_rejected_full',
                $order->id
            );
        }
    }

    public function sendRefundProcessed(Order $order): void
    {
        $order->loadMissing('customer');

        if ($order->customer?->email) {
            $this->dispatchMail(
                $order->customer->email,
                new CustomerOrderRefunded($order),
                'customer_order_refunded',
                $order->id
            );
        }
    }

    private function dispatchMail(string $recipient, Mailable $mailable, string $context, int $orderId): void
    {
        try {
            Mail::to($recipient)->send($mailable);
        } catch (\Throwable $e) {
            Log::error('Mail notification failed.', [
                'context' => $context,
                'order_id' => $orderId,
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
