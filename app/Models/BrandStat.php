<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrandStat extends Model
{
    protected $fillable = ['value', 'label', 'icon', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
