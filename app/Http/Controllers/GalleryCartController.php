<?php
namespace App\Http\Controllers;
use App\Models\GalleryCartItem;
use App\Models\GalleryProduct;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GalleryCartController extends Controller {
    private function sid(): string { return session()->getId(); }

    public function add(Request $request): JsonResponse {
        $request->validate(['product_id'=>'required|exists:gallery_products,id','quantity'=>'integer|min:1|max:50']);
        $product = GalleryProduct::findOrFail($request->product_id);
        $item = GalleryCartItem::firstOrNew(['session_id'=>$this->sid(),'gallery_product_id'=>$product->id,'size'=>$product->size]);
        $item->quantity = ($item->exists ? $item->quantity : 0) + ($request->quantity ?? 1);
        $item->unit_price = $product->price;
        $item->save();
        $count = GalleryCartItem::where('session_id',$this->sid())->sum('quantity');
        return response()->json([
            'success'=>true,
            'message'=>$product->name.' added to cart!',
            'cart_count'=>$count,
            'product'=>['name'=>$product->name,'image'=>$product->image,'price'=>$product->price],
        ]);
    }

    public function count(): JsonResponse {
        $count = GalleryCartItem::where('session_id',$this->sid())->sum('quantity');
        return response()->json(['count'=>$count]);
    }

    public function remove(GalleryCartItem $item): JsonResponse {
        $item->delete();
        $count = GalleryCartItem::where('session_id',$this->sid())->sum('quantity');
        return response()->json(['success'=>true,'cart_count'=>$count]);
    }
}
