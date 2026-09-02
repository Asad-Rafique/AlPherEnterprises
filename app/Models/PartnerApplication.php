<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerApplication extends Model
{
    protected $fillable = [
        'full_name',
        'company',
        'country',
        'partnership_type',
        'estimated_annual_volume',
        'message',
        'status',
        'reference_code',
        'reviewed_at',
    ];

    protected $casts = [
        'estimated_annual_volume' => 'integer',
        'reviewed_at'             => 'datetime',
    ];

    public static function partnershipTypes(): array
    {
        return [
            'fashion_retailer'  => 'Fashion Retailer',
            'importer'          => 'Importer',
            'distributor'       => 'Distributor',
            'online_reseller'   => 'Online Reseller',
        ];
    }

    public function generateReference(): string
    {
        return 'LLP-' . strtoupper(substr(md5(uniqid()), 0, 9));
    }
}