<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InnovationResearchArea extends Model
{
    protected $fillable = [
        'icon', 'title', 'description', 'is_active', 'sort_order',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
