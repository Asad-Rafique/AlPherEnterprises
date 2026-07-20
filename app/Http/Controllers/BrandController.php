<?php

namespace App\Http\Controllers;

use App\Models\BrandStat;

class BrandController extends Controller
{
    public function index()
    {
        $stats = BrandStat::active()->get();

        return view('brand.index', compact('stats'));
    }
}
