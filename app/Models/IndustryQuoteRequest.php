<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndustryQuoteRequest extends Model
{
    protected $fillable = [
        'name', 'email', 'company', 'country',
        'industry_type', 'quantity', 'message',
        'status', 'reference_code',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function generateReference(): string
    {
        return 'IND-' . strtoupper(substr(md5(uniqid()), 0, 9));
    }

    public static function industryTypes(): array
    {
        return [
            'football_clubs' => 'Football Clubs',
            'academies'      => 'Academies',
            'sports_brands'  => 'Sports Brands',
            'retailers'      => 'Retailers & Distributors',
            'events'         => 'Events & Promo',
        ];
    }
}
