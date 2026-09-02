<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDistributorApplicationRequest;
use App\Models\DistributorApplication;
use App\Models\DistributorProgramFeature;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DistributorController extends Controller
{
    /**
     * Display the Distributor & Franchise Portal page.
     */
    public function index(): View
    {
        $features = DistributorProgramFeature::orderBy('sort_order')->get();

        return view('distributors.index', [
            'features' => $features,
        ]);
    }

    /**
     * Store a new distributor application.
     */
    public function store(StoreDistributorApplicationRequest $request): RedirectResponse
    {
        DistributorApplication::create($request->validated());

        return redirect()
            ->route('distributors.index')
            ->with('status', 'Thanks — your application has been received. Our team responds within 2 business days.');
    }
}