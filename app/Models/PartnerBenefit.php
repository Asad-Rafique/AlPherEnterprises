<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerBenefit extends Model
{
    protected $fillable = ['title','is_active','sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
