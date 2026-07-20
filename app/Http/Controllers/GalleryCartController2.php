<?php
namespace App\Http\Controllers;

use App\Models\GalleryCartItem;
use App\Models\GalleryProduct;
use Illuminate\Http\Request;

class GalleryCartController2 extends Controller
{
    private function sid(Request $request)
    {
        if (!$request->session()->has('gallery_cart_sid')) {
            $request->session()->put('gallery_cart_sid', uniqid('cart_', true));
        }
        return $request->session()->get('gallery_cart_sid');
    }

    // Show the cart page
    public function index(Request $request)
    {
        $items = GalleryCartItem::with('product')
            ->where('session_id', $this->sid($request))
            ->get();

        $subtotal = $items->sum(fn($i) => $i->unit_price * $i->quantity);

        return view('gallery.cart.index', compact('items', 'subtotal'));
    }

    // Add product to cart
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:gallery_products,id',
            'quantity'   => 'nullable|integer|min:1|max:50',
        ]);

        $sid = $this->sid($request);
        $product = GalleryProduct::findOrFail($request->product_id);
        $qty = $request->quantity ?? 1;

        $item = GalleryCartItem::where('session_id', $sid)
            ->where('gallery_product_id', $product->id)
            ->first();

        if ($item) {
            $item->quantity += $qty;
            $item->save();
        } else {
            $item = GalleryCartItem::create([
                'session_id'         => $sid,
                'gallery_product_id' => $product->id,
                'quantity'           => $qty,
                'size'               => $product->size ?? '5',
                'unit_price'         => $product->price,
            ]);
        }

        $count = GalleryCartItem::where('session_id', $sid)->sum('quantity');

        return response()->json([
            'success'    => true,
            'cart_count' => $count,
        ]);
    }

    // Update quantity
    public function updateQty(Request $request, $id)
    {
        $item = GalleryCartItem::where('session_id', $this->sid($request))->findOrFail($id);
        $qty = max(1, min(50, (int) $request->input('quantity', 1)));
        $item->update(['quantity' => $qty]);

        return response()->json(['success' => true, 'quantity' => $item->quantity]);
    }

    // Remove item
    public function remove(Request $request, $item)
    {
        GalleryCartItem::where('session_id', $this->sid($request))
            ->where('id', $item)
            ->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }
        return redirect()->route('gallery.cart.index');
    }

    // Cart item count (for nav badge)
    public function count(Request $request)
    {
        $count = GalleryCartItem::where('session_id', $this->sid($request))->sum('quantity');
        return response()->json(['count' => $count]);
    }
}