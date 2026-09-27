<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

        'refund_reference_number', // Added for simultaneous rejections
        
        'refund_receipt_image',     // Added for simultaneous rejections

        'delivery_receipt_image'

    ];

    public function customer()
    {
        return $this->belongsTo(
            User::class,
            'customer_id'
        );
    }

    public function driver()
    {
        return $this->belongsTo(
            Driver::class
        );
    }

    public function items()
    {
        return $this->hasMany(
            OrderItem::class
        );
    }

    public function payment()
    {
        return $this->hasOne(
            Payment::class
        );
    }
}