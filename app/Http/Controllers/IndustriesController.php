<?php

namespace App\Http\Controllers;

use App\Models\IndustrySolution;
use App\Models\IndustryQuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class IndustriesController extends Controller
{
    /** GET /industry-solutions */
    public function index()
    {
        $solutions = IndustrySolution::active()->get();
        $industryTypes = IndustryQuoteRequest::industryTypes();

        return view('industries.index', compact(
            'solutions',
            'industryTypes'
        ));
    }

    /** POST /industry-solutions/quote — AJAX save to DB */
    public function quote(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'company'       => 'nullable|string|max:255',
            'country'       => 'nullable|string|max:100',
            'industry_type' => 'required|in:fashion_retailers,boutiques,fashion_brands,distributors,events',
            'quantity'      => 'nullable|integer|min:1',
            'message'       => 'nullable|string|max:2000',
        ]);

        $req = IndustryQuoteRequest::create($validated);

        $req->reference_code = $req->generateReference();
        $req->save();

        return response()->json([
            'success'   => true,
            'reference' => $req->reference_code,
            'message'   => 'Quote request sent! We\'ll respond within 24 hours.',
        ]);
    }
}