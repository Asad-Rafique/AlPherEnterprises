<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndustryQuoteRequest extends Model
{
    protected $fillable = [
        'name',
        'email',
        'company',
        'country',
        'industry_type',
        'quantity',
        'message',
        'status',
        'reference_code',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    /**
     * Generate a unique reference code for industry quote requests.
     */
    public function generateReference(): string
    {
        return 'IND-' . strtoupper(substr(md5(uniqid()), 0, 9));
    }

    /**
     * Industries and businesses served by Legacy Leather.
     */
    public static function industryTypes(): array
{
    return [
        'fashion_brands'      => 'Fashion Brands',
        'retailers'           => 'Retailers & Distributors',
        'motorcycle_brands'   => 'Motorcycle & Lifestyle Brands',
        'private_label'       => 'Private Label Brands',
        'corporate_clients'   => 'Corporate & Promotional Clients',
    ];
}
}