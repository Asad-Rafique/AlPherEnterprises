<?php

namespace App\Http\Controllers;

use App\Models\GalleryOrder;
use App\Models\SavedDesign;
use App\Models\WishlistItem;

class DashboardController extends Controller
{
    public function index()
    {
        $latestOrder = GalleryOrder::with('items')
            ->latest('created_at')
            ->first();

        $savedDesigns = SavedDesign::latest('created_at')
            ->get();

        $wishlist = WishlistItem::with('product')
            ->latest('created_at')
            ->get();

        $inTransitCount = $latestOrder
            ? ($latestOrder->status === 'in_production' ||
               $latestOrder->status === 'shipped' ? 1 : 0)
            : 0;

        return view('account.dashboard', compact(
            'latestOrder',
            'savedDesigns',
            'wishlist',
            'inTransitCount'
        ));
    }
}