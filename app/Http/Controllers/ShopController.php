<?php

namespace App\Http\Controllers;

use App\Models\GalleryProduct;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = GalleryProduct::query();

        // Search
        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        // Sort
        match ($request->get('sort', 'featured')) {
            'price_asc' => $query->orderBy('price', 'asc'),

            'price_desc' => $query->orderBy('price', 'desc'),

            'newest' => $query->orderBy('created_at', 'desc'),

            'rating' => $query->orderBy('rating', 'desc'),

            default => $query
                ->orderBy('sort_order')
                ->orderBy('is_featured', 'desc'),
        };

        $products = $query
            ->paginate(100)
            ->withQueryString();

        $totalCount = GalleryProduct::count();

        $categories = [
            'men'   => 'Men',
            'women' => 'Women',
            'kids'  => 'Kids',
        ];

        return view('shop.index', compact(
            'products',
            'totalCount',
            'categories'
        ));
    }
}