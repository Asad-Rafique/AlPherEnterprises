<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndustrySolution extends Model
{
    protected $fillable = [
        'solution_number', 'title', 'description',
        'image', 'features', 'image_right',
        'is_active', 'sort_order',
    ];

    protected $casts = [
        'features'    => 'array',
        'image_right' => 'boolean',
        'is_active'   => 'boolean',
    ];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
