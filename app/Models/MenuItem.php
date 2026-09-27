<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'capacity',
        'price',
        'image_path',
        'status'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}