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
        
        // NEW STABLE FIELD MAPPING pipeline TO VIEW DECK ROWS
        'notification_email', 
        
        'business_address',
        'checkout_policy_notice',
        'max_orders_per_day'
    ];
}
