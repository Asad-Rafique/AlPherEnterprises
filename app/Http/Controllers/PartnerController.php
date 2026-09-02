<?php

namespace App\Http\Controllers;

use App\Models\PartnerApplication;
use App\Models\PartnerType;
use App\Models\PartnerBenefit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PartnerController extends Controller
{
    /** GET /partners — Partner Program page */
    public function index()
    {
        $partnerTypes = PartnerType::active()->get();
        $benefits = PartnerBenefit::active()->get();
        $partnershipTypes = PartnerApplication::partnershipTypes();

        return view('partners.index', compact(
            'partnerTypes',
            'benefits',
            'partnershipTypes'
        ));
    }

    /** POST /partners/apply — submit partner application (AJAX) */
    public function apply(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:100',

            'partnership_type' =>
                'required|in:fashion_retailer,importer,distributor,online_reseller',

            'estimated_annual_volume' => 'nullable|integer|min:0',
            'message' => 'nullable|string|max:2000',
        ]);

        $application = PartnerApplication::create($validated);

        $application->reference_code =
            $application->generateReference();

        $application->save();

        return response()->json([
            'success' => true,
            'reference' => $application->reference_code,
            'message' =>
                'Application submitted! We review applications within 2 business days.',
        ]);
    }
}