<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GlobalProject extends Model
{
    protected $fillable = [
        'country', 'country_code', 'client_name',
        'project_type', 'jackets_count', 'image',
        'flag_emoji', 'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active'   => 'boolean',
    ];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
