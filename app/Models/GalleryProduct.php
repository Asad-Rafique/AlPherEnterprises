<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class GalleryProduct extends Model {
    protected $fillable = [
        'name','slug','category','series','badge','badge_color',
        'price','original_price','image','rating','review_count',
        'is_customizable','in_stock','stock_count','description',
        'material','size','is_featured','sort_order',
    ];
    protected $casts = [
        'price'=>'decimal:2','original_price'=>'decimal:2',
        'rating'=>'decimal:1','is_customizable'=>'boolean',
        'in_stock'=>'boolean','is_featured'=>'boolean',
    ];
    public function getRouteKeyName(): string { return 'slug'; }
    public function cartItems() { return $this->hasMany(GalleryCartItem::class); }

    public static function categoryLabel($key)
{
    return match($key) {
        'match' => 'Match',
        'training' => 'Training',
        'club' => 'Club',
        'academy' => 'Academy',
        'premium' => 'Premium',
        'tournament' => 'Tournament',
        'promotional' => 'Promotional',
        'futsal' => 'Futsal',
        'mini' => 'Mini',
        'signature' => 'Signature',
        default => ucfirst($key),
    };
}
}
