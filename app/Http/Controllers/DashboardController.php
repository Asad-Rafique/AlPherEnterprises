<?php
namespace App\Http\Controllers;

use App\Models\GalleryOrder;
use App\Models\SavedDesign;
use App\Models\WishlistItem;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $orders = GalleryOrder::with('items')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        $savedDesigns = SavedDesign::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        $wishlist = WishlistItem::with('product')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        $inTransitCount = $orders->whereIn('status', ['in_production', 'shipped'])->count();

        return view('account.dashboard', compact('user', 'orders', 'savedDesigns', 'wishlist', 'inTransitCount'));
    }
}