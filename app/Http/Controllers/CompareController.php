<?php

namespace App\Http\Controllers;

use App\Models\Legacy;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompareController extends Controller
{
    /**
     * Display the Legacy Leather Comparison Tool page.
     *
     * Supports an optional ?ids=1,2,3,4 query string so links elsewhere on
     * the site (e.g. "Compare" buttons on product cards) can pass a custom
     * selection.
     */
    public function index(Request $request): View
    {
        $ids = $request->query('ids');

        if ($ids) {
            $idArray = array_filter(explode(',', $ids));
            $jackets = Legacy::whereIn('id', $idArray)->ordered()->get();
        } else {
            $jackets = Legacy::ordered()->get();
        }

        return view('compare.index', [
            'jackets' => $jackets,
        ]);
    }
}