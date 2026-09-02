<?php

namespace App\Http\Controllers;

use App\Models\IndustryQuoteRequest;
use Illuminate\Http\Request;

class IndustryQuoteRequestController extends Controller
{
    public function store(Request $request)
    {
        try {
            IndustryQuoteRequest::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'company' => $request->input('company'),
                'country' => $request->input('country'),
                'industry_type' => $request->input('industry_type'),
                'quantity' => $request->input('quantity'),
                'message' => $request->input('message'),
                'status' => 'new',
                'reference_code' => 'IND-' . strtoupper(substr(md5(uniqid()), 0, 9)),
            ]);

            return back()->with(
                'success',
                'Your industry quote request has been submitted successfully!'
            );

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}