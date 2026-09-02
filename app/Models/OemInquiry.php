<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OemInquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'company',
        'country',
        'phone',
        'website',
        'partnership_type',
        'jacket_type',
        'annual_volume',
        'first_order_qty',
        'needs_nda',
        'needs_design_help',
        'message',
        'status',
        'reference_code',
        'followed_up_at',
    ];

    protected $casts = [
        'needs_nda'         => 'boolean',
        'needs_design_help' => 'boolean',
        'followed_up_at'    => 'datetime',
        'annual_volume'     => 'integer',
        'first_order_qty'   => 'integer',
    ];

    public static function partnershipTypes(): array
    {
        return [
            'private_label' => 'Private Label',
            'oem'           => 'OEM Manufacturing',
            'fashion_brand' => 'Fashion Brand',
            'retailer'      => 'Retail Store',
            'distributor'   => 'Distributor',
            'wholesale'     => 'Wholesale Buyer',
        ];
    }

    public static function jacketTypes(): array
    {
        return [
            'biker'      => 'Biker Jacket',
            'bomber'     => 'Bomber Jacket',
            'cafe_racer' => 'Cafe Racer',
            'varsity'    => 'Varsity Jacket',
            'aviator'    => 'Aviator Jacket',
            'suede'      => 'Suede Jacket',
            'hooded'     => 'Hooded Leather Jacket',
            'custom'     => 'Custom Design',
        ];
    }

    public function generateReference(): string
    {
        return 'LL-' . strtoupper(substr(md5(uniqid()), 0, 8));
    }
}