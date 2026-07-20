<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingProcess;
use App\Models\ManufacturingStat;
use App\Models\Certification;
use App\Models\FactoryTourRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ManufacturingController extends Controller
{
    /** GET /manufacturing — main page */
    public function index()
    {
        $processes = ManufacturingProcess::active()->get();
        $stats     = ManufacturingStat::active()->get();
        $certs     = Certification::active()->get();

        return view('manufacturing.index', compact('processes', 'stats', 'certs'));
    }

    /** POST /manufacturing/tour — submit factory tour request (AJAX) */
    public function bookTour(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'company'         => 'nullable|string|max:255',
            'country'         => 'nullable|string|max:100',
            'phone'           => 'nullable|string|max:50',
            'preferred_date'  => 'nullable|date|after:today',
            'visit_type'      => 'required|in:in_person,virtual',
            'message'         => 'nullable|string|max:1000',
        ]);

        $tour = FactoryTourRequest::create($validated);
        $tour->reference_code = $tour->generateReference();
        $tour->save();

        return response()->json([
            'success'   => true,
            'reference' => $tour->reference_code,
            'message'   => 'Tour request submitted! We\'ll confirm your slot within 24 hours.',
        ]);
    }
}
