<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\GalleryProduct;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    private function sessionId(): string
    {
        return session()->getId();
    }

    /** GET /cart — view cart page */
    public function index()
    {
        $items = CartItem::with('product')
            ->where('session_id', $this->sessionId())
            ->get();

        $subtotal = $items->sum(fn($i) => $i->unit_price * $i->quantity);
        $shipping = $subtotal >= 200 ? 0 : 15;
        $total    = $subtotal + $shipping;

        return view('cart.index', compact('items', 'subtotal', 'shipping', 'total'));
    }

    /** POST /cart/add — add item (AJAX) */
    public function add(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:gallery_products,id',
            'quantity'   => 'integer|min:1|max:50',
            'size'       => 'nullable|in:3,4,5',
        ]);

        $product = GalleryProduct::findOrFail($request->product_id);
        $sid     = $this->sessionId();
        $size    = $request->size ?? $product->size ?? '5';
        $qty     = $request->quantity ?? 1;

        $item = CartItem::firstOrNew([
            'session_id'         => $sid,
            'gallery_product_id' => $product->id,
            'size'               => $size,
        ]);

        $item->quantity   = ($item->exists ? $item->quantity : 0) + $qty;
        $item->unit_price = $product->price;
        $item->save();

        $count = CartItem::where('session_id', $sid)->sum('quantity');

        return response()->json([
            'success'    => true,
            'message'    => "{$product->name} added to cart!",
            'cart_count' => $count,
            'product'    => [
                'id'    => $product->id,
                'name'  => $product->name,
                'image' => $product->image_url,
                'price' => $product->price,
            ],
        ]);
    }

    /** PATCH /cart/{item}/update — change quantity (AJAX) */
    public function update(Request $request, CartItem $item): JsonResponse
    {
        $request->validate(['quantity' => 'required|integer|min:0|max:50']);

        if ($request->quantity == 0) {
            $item->delete();
        } else {
            $item->update(['quantity' => $request->quantity]);
        }

        $sid      = $this->sessionId();
        $items    = CartItem::with('product')->where('session_id', $sid)->get();
        $subtotal = $items->sum(fn($i) => $i->unit_price * $i->quantity);
        $shipping = $subtotal >= 200 ? 0 : 15;

        return response()->json([
            'success'    => true,
            'subtotal'   => number_format($subtotal, 2),
            'shipping'   => number_format($shipping, 2),
            'total'      => number_format($subtotal + $shipping, 2),
            'cart_count' => CartItem::where('session_id', $sid)->sum('quantity'),
            'removed'    => $request->quantity == 0,
        ]);
    }

    /** DELETE /cart/{item}/remove — remove item (AJAX) */
    public function remove(CartItem $item): JsonResponse
    {
        $sid = $this->sessionId();
        $item->delete();
        $count = CartItem::where('session_id', $sid)->sum('quantity');

        return response()->json(['success' => true, 'cart_count' => $count]);
    }

    /** GET /cart/count — badge count (AJAX) */
    public function count(): JsonResponse
    {
        $count = CartItem::where('session_id', $this->sessionId())->sum('quantity');
        return response()->json(['count' => $count]);
    }
}
