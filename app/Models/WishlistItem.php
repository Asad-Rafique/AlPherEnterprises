<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class WishlistItem extends Model
{
    protected $fillable = ['user_id', 'gallery_product_id'];

    public function product() {
        return $this->belongsTo(GalleryProduct::class, 'gallery_product_id');
    }
}