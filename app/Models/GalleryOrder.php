<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryOrder extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'session_id',
        'email',
        'phone',
        'first_name',
        'last_name',
        'address',
        'city',
        'state',
        'zip',
        'subtotal',
        'total',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(GalleryOrderItem::class);
    }
}