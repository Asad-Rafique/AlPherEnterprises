<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class GalleryCartItem extends Model
{
    protected $fillable = ['session_id', 'gallery_product_id', 'quantity', 'size', 'unit_price'];

    public function product()
    {
        return $this->belongsTo(GalleryProduct::class, 'gallery_product_id');
    }
}