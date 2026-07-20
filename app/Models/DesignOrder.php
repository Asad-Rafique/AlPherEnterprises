<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DesignOrder extends Model
{
    protected $fillable = [
        'custom_design_id', 'customer_name', 'customer_email',
        'customer_company', 'customer_country', 'customer_phone',
        'quantity', 'size', 'unit_price', 'total_price',
        'status', 'order_reference', 'notes',
    ];

    protected $casts = [
        'unit_price'  => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function design(): BelongsTo
    {
        return $this->belongsTo(CustomDesign::class, 'custom_design_id');
    }
}
