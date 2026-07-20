<?php

namespace App\Http\Controllers;

use App\Models\GalleryProduct;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /** GET /products/{product} — product detail with 3D rotating preview */
    public function show(GalleryProduct $product)
    {
        $related = GalleryProduct::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->orderByDesc('rating')
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }
}
