<?php

namespace App\Http\Controllers;

use App\Models\GlobalProject;

class GlobalProjectController extends Controller
{
    public function index()
    {
        $projects = GlobalProject::where('is_active', 1)
            ->orderBy('sort_order')
            ->get();

        return view('global.index', compact('projects'));
    }
}