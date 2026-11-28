<?php

namespace App\Models;

use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'tracking_number',
        'customer_id',
        'delivery_type',
        'pickup_date',
        'pickup_time',
        'address',
        'recipient_name',
        'recipient_contact',
        'landmark',
        'delivery_area_id',
        'delivery_fee',
        'order_type',
        'notes',
        'total_amount',
        'payment_status',
        'order_status',
        'driver_id',
        'assigned_at',
        'rejection_reason',
        'refund_reference_number',
        'refund_receipt_image',
        'delivery_receipt_image',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'delivery_fee' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'assigned_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function deliveryArea(): BelongsTo
    {
        return $this->belongsTo(DeliveryArea::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function isManualCallOrder(): bool
    {
        return str_starts_with((string) $this->tracking_number, 'CALL-') || $this->customer_id === null;
    }

    public function customerDisplayName(): string
    {
        if ($this->isManualCallOrder()) {
            return $this->recipient_name ?: 'Walk-In Customer';
        }

        return $this->customer?->name ?: ($this->recipient_name ?: 'Customer');
    }

    public function customerDisplayPhone(): string
    {
        return $this->recipient_contact ?: ($this->customer?->phone ?: 'No Phone');
    }

    public function foodSubtotal(): string
    {
        return Money::subtract($this->total_amount, $this->delivery_fee ?? 0);
    }

    public static function isImagePurged(?string $path): bool
    {
        if (! $path) {
            return true;
        }

        $sentinel = config('ilaanju.purged_image_sentinel', 'purged_to_save_space.jpg');

        return $path === $sentinel || str_contains($path, '[PURGED]');
    }

    public function daysUntilEvent(): int
    {
        return (int) now()->startOfDay()->diffInDays(Carbon::parse($this->pickup_date)->startOfDay(), false);
    }

    public function canBeCancelledByCustomer(): bool
    {
        $cancellableStatuses = [OrderStatus::New->value, OrderStatus::Preparing->value];
        $cancellablePayments = [OrderPaymentStatus::Pending->value, OrderPaymentStatus::Verified->value];

        return in_array($this->order_status, $cancellableStatuses, true)
            && in_array($this->payment_status, $cancellablePayments, true)
            && $this->daysUntilEvent() >= config('ilaanju.cancellation_lock_days', 5);
    }
}
