<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class GalleryCartItem extends Model {
    protected $table = 'gallery_cart_items';
    protected $fillable = ['session_id','gallery_product_id','quantity','size','unit_price'];
    protected $casts = ['unit_price'=>'decimal:2'];
    public function product() { return $this->belongsTo(GalleryProduct::class,'gallery_product_id'); }
    public function getSubtotalAttribute(): float { return $this->unit_price * $this->quantity; }
}
