<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class DistributorApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'contact_name',
        'email',
        'phone',
        'country_territory',
        'years_in_fashion_retail',
        'business_details',
        'status',
    ];

    protected $casts = [
        'years_in_fashion_retail' => 'integer',
    ];

    /**
     * Applications waiting to be triaged by the sales team.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }
}
