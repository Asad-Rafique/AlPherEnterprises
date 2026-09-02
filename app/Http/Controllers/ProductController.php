<?php

namespace App\Http\Controllers;

use App\Models\GalleryProduct;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');

        $query = GalleryProduct::query()
            ->orderBy('sort_order');

        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }

        $products = $query->paginate(100);

        $categories = [
            'men',
            'women',
            'kids',
        ];

        return view('products.index', compact(
            'products',
            'categories',
            'category'
        ));
    }

    public function show(GalleryProduct $product)
    {
        $related = GalleryProduct::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->orderByDesc('is_featured')
            ->take(4)
            ->get();

        return view('products.show', compact(
            'product',
            'related'
        ));
    }
}