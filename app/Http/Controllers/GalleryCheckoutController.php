<?php

namespace App\Http\Controllers;

use App\Models\GalleryCartItem;
use App\Models\GalleryOrder;
use App\Models\GalleryOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GalleryCheckoutController extends Controller
{
    private function sid(Request $request)
    {
        return $request->session()->get('gallery_cart_sid');
    }

    public function index(Request $request)
    {
        $items = GalleryCartItem::with('product')
            ->where('session_id', $this->sid($request))
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('gallery.cart.index');
        }

        $subtotal = $items->sum(
            fn($i) => $i->unit_price * $i->quantity
        );

        return view('gallery.checkout.index', compact('items', 'subtotal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'email'      => 'required|email',
            'phone'      => 'nullable|string',
            'first_name' => 'required|string',
            'last_name'  => 'required|string',
            'address'    => 'required|string',
            'city'       => 'required|string',
            'state'      => 'nullable|string',
            'zip'        => 'nullable|string',
        ]);

        $sid = $this->sid($request);

        $items = GalleryCartItem::with('product')
            ->where('session_id', $sid)
            ->get();

        if ($items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty'
            ], 422);
        }

        $subtotal = $items->sum(
            fn($i) => $i->unit_price * $i->quantity
        );

        /*
        |--------------------------------------------------------------------------
        | Create Order
        |--------------------------------------------------------------------------
        | If the customer is logged in, their user ID will be saved with
        | the order. This allows the dashboard to show their own history.
        */

        $order = GalleryOrder::create([
            'user_id'      => Auth::id(),

            'order_number' => 'LL-' . strtoupper(Str::random(8)),
            'session_id'   => $sid,

            'email'        => $request->email,
            'phone'        => $request->phone,

            'first_name'   => $request->first_name,
            'last_name'    => $request->last_name,

            'address'      => $request->address,
            'city'         => $request->city,
            'state'        => $request->state,
            'zip'          => $request->zip,

            'subtotal'     => $subtotal,
            'total'        => $subtotal,
            'status'       => 'processing',
        ]);

        foreach ($items as $item) {
            GalleryOrderItem::create([
                'gallery_order_id'   => $order->id,
                'gallery_product_id' => $item->gallery_product_id,
                'product_name'       => $item->product->name,
                'quantity'           => $item->quantity,
                'unit_price'         => $item->unit_price,
            ]);
        }

        GalleryCartItem::where('session_id', $sid)->delete();

        return response()->json([
            'success' => true,
            'order_number' => $order->order_number,
            'redirect' => route(
                'gallery.checkout.success',
                $order->order_number
            ),
        ]);
    }

    public function success($orderNumber)
    {
        $order = GalleryOrder::with('items')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view(
            'gallery.checkout.success',
            compact('order')
        );
    }
}