<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class GalleryOrderItem extends Model
{
    protected $fillable = ['gallery_order_id','gallery_product_id','product_name','quantity','unit_price'];

    public function order() {
        return $this->belongsTo(GalleryOrder::class, 'gallery_order_id');
    }
    public function product() {
        return $this->belongsTo(GalleryProduct::class, 'gallery_product_id');
    }
}