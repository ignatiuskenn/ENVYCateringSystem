<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'business_name',
        'gcash_name',
        'gcash_number',
        'gcash_qr_image',
        'contact_number',
        'notification_email',
        'business_address',
        'checkout_policy_notice',
        'max_orders_per_day',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'max_orders_per_day' => 'integer',
        ];
    }

    public function dailyCapacity(): int
    {
        return $this->max_orders_per_day ?? (int) config('ilaanju.default_max_orders_per_day', 5);
    }
}
