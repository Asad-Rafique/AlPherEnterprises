<?php

namespace App\Http\Controllers;

use App\Models\InnovationResearchArea;
use App\Models\InnovationCollabRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class InnovationController extends Controller
{
    /** GET /innovation */
    public function index()
    {
        $areas = InnovationResearchArea::active()->get();
        return view('innovation.index', compact('areas'));
    }

    /** POST /innovation/collab — save co-develop request to DB */
    public function collab(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'company'      => 'nullable|string|max:255',
            'country'      => 'nullable|string|max:100',
            'project_type' => 'nullable|string|max:100',
            'message'      => 'nullable|string|max:2000',
        ]);

        $req = InnovationCollabRequest::create($validated);
        $req->reference_code = $req->generateReference();
        $req->save();

        return response()->json([
            'success'   => true,
            'reference' => $req->reference_code,
            'message'   => 'Request received! Our innovation team will reach out within 48 hours.',
        ]);
    }
}
