<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    /** GET /contact */
    public function index()
    {
        return view('contact.index');
    }

    /** POST /contact/send — AJAX form submit → save to DB */
    public function send(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $msg = ContactMessage::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'subject'    => $validated['subject'] ?? null,
            'message'    => $validated['message'],
            'ip_address' => $request->ip(),
        ]);

        $msg->reference_code = $msg->generateReference();
        $msg->save();

        return response()->json([
            'success'   => true,
            'reference' => $msg->reference_code,
            'message'   => 'Message sent! We\'ll reply within 4 business hours.',
        ]);
    }
}
