<?php
namespace App\Http\Controllers;
use App\Models\GalleryProduct;
use Illuminate\Http\Request;

class GalleryProductController extends Controller {
    public function show(GalleryProduct $product) {
        $related = GalleryProduct::where('category', $product->category)
            ->where('id','!=',$product->id)
            ->orderByDesc('is_featured')
            ->take(4)->get();
        return view('products.show3', compact('product','related'));
    }
}
