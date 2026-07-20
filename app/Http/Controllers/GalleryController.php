<?php
namespace App\Http\Controllers;
use App\Models\GalleryProduct;
use Illuminate\Http\Request;

class GalleryController extends Controller {
    public function index(Request $request) {
        $category = $request->get('category');
        $query = GalleryProduct::query()->orderBy('sort_order');
        if ($category && $category !== 'all') {
            $query->where('category', $category);
        }
        $products = $query->get();
        $categories = [
    'all'=>'All','match'=>'Match','training'=>'Training',
    'club'=>'Club','academy'=>'Academy','premium'=>'Premium',
    'tournament'=>'Tournament','promotional'=>'Promotional',
    'futsal'=>'Futsal','mini'=>'Mini','signature'=>'Signature'
        ];
        return view('gallery.index', compact('products', 'categories', 'category'));
    }
}
