<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomDesign extends Model
{
    protected $fillable = [
        'session_id', 'base_type', 'primary_color', 'secondary_color',
        'accent_color', 'pattern', 'logo_monogram', 'player_name',
        'logo_file_path', 'size', 'base_price', 'total_price',
        'status', 'reference_code',
    ];

    protected $casts = [
        'base_price'  => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(DesignOrder::class);
    }

    // Base prices per type
    public static function basePrices(): array
    {
        return [
            'pro_match' => 69.00,
            'training'  => 45.00,
            'club'      => 79.00,
            'premium'   => 99.00,
        ];
    }

    // Price add-ons
    public static function priceAddOns(): array
    {
        return [
            'logo_monogram' => 5.00,
            'player_name'   => 3.00,
            'logo_file'     => 8.00,
        ];
    }

    public static function baseLabels(): array
    {
        return [
            'pro_match' => 'Pro Match',
            'training'  => 'Training',
            'club'      => 'Club',
            'premium'   => 'Premium',
        ];
    }

    public static function patternLabels(): array
    {
        return [
            'hexagon'  => 'Hexagon',
            'classic'  => 'Classic 32',
            'stripes'  => 'Stripes',
            'diamond'  => 'Diamond',
            'wave'     => 'Wave',
            'geo'      => 'Geometric',
        ];
    }

    public function generateReference(): string
    {
        return 'FZ-' . strtoupper(substr(md5(uniqid()), 0, 8));
    }

    public function calculatePrice(): float
    {
        $base = self::basePrices()[$this->base_type] ?? 69.00;
        $add  = 0;
        if ($this->logo_monogram) $add += self::priceAddOns()['logo_monogram'];
        if ($this->player_name)   $add += self::priceAddOns()['player_name'];
        if ($this->logo_file_path)$add += self::priceAddOns()['logo_file'];
        return $base + $add;
    }
}
