<?php

namespace App\Http\Controllers;

use App\Models\Football;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompareController extends Controller
{
    /**
     * Display the Football Comparison Tool page.
     *
     * Supports an optional ?ids=1,2,3,4 query string so links elsewhere on
     * the site (e.g. "Compare" buttons on product cards) can pass a custom
     * selection. Falls back to the footballs flagged is_default_compare.
     */
    public function index(Request $request): View
    {
        $ids = $request->query('ids');

        if ($ids) {
            $idArray   = array_filter(explode(',', $ids));
            $footballs = Football::whereIn('id', $idArray)->ordered()->get();
        } else {
            $footballs = Football::defaultCompare()->ordered()->get();
        }

        return view('compare.index', [
            'footballs' => $footballs,
        ]);
    }
}
