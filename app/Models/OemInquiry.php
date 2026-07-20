<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OemInquiry extends Model
{
    protected $fillable = [
        'name','email','company','country','phone','website',
        'partnership_type','ball_type','annual_volume','first_order_qty',
        'needs_nda','needs_design_help','message','status',
        'reference_code','followed_up_at',
    ];

    protected $casts = [
        'needs_nda'          => 'boolean',
        'needs_design_help'  => 'boolean',
        'followed_up_at'     => 'datetime',
        'annual_volume'      => 'integer',
        'first_order_qty'    => 'integer',
    ];

    public static function partnershipTypes(): array
    {
        return [
            'white_label'       => 'White Label Production',
            'private_label'     => 'Private Label',
            'oem_manufacturing' => 'OEM Manufacturing',
            'custom_branding'   => 'Custom Branding',
            'full_package'      => 'Full Package (Design + Produce + Ship)',
        ];
    }

    public static function ballTypes(): array
    {
        return [
            'match'    => 'Match Balls',
            'training' => 'Training Balls',
            'club'     => 'Club Editions',
            'futsal'   => 'Futsal',
            'mini'     => 'Mini / Promotional',
            'all'      => 'All Types',
        ];
    }

    public function generateReference(): string
    {
        return 'OEM-' . strtoupper(substr(md5(uniqid()), 0, 9));
    }
}
