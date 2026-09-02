<?php

namespace App\Http\Controllers;

use App\Models\QuoteRequest;
use Illuminate\Http\Request;

class QuoteRequestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email' => 'bail|required|string|max:255|email:filter',
            'company'   => 'nullable|string|max:255',
            'country'   => 'nullable|string|max:100',
            'phone'     => 'nullable|string|max:50',
            'product_type' => 'nullable|string|max:100',
            'quantity'  => 'nullable|integer|min:1',
            'message'   => 'nullable|string|max:2000',
        ]);

        QuoteRequest::create($validated);

        return back()->with('success', 'Your quote request has been submitted. We\'ll respond within 24 hours.');
    }
}
