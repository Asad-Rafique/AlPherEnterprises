<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OemCaseStudy extends Model
{
    protected $fillable = [
        'client_name',
        'client_country',
        'industry',
        'partnership_type',
        'units_delivered',
        'product_type',
        'challenge',
        'solution',
        'result',
        'image_url',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_featured'    => 'boolean',
        'is_active'      => 'boolean',
        'units_delivered' => 'integer',
    ];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)
                 ->orderBy('sort_order');
    }

    public function scopeFeatured($q)
    {
        return $q->where('is_featured', true);
    }
}