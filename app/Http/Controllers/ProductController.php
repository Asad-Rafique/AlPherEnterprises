<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $query = Product::query()->orderBy('sort_order');

        if ($category) {
            $query->byCategory($category);
        }

        $products = $query->paginate(100);

        $categories = [
            'match', 'training', 'club', 'academy',
            'tournament', 'promotional', 'futsal', 'mini', 'signature',
        ];

        return view('products.index', compact('products', 'categories', 'category'));
    }

    public function show(Product $product)
    {
        $related = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->orderByDesc('is_featured')
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }
}