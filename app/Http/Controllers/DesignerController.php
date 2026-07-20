<?php

namespace App\Http\Controllers;

use App\Models\CustomDesign;
use App\Models\DesignOrder;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class DesignerController extends Controller
{
    /** GET /customizer — show the designer page */
    public function index()
    {
        $bases    = CustomDesign::baseLabels();
        $prices   = CustomDesign::basePrices();
        $patterns = CustomDesign::patternLabels();

        // Load existing draft from session if present
        $design = CustomDesign::where('session_id', session()->getId())
            ->where('status', 'draft')
            ->latest()
            ->first();

        return view('designer.index', compact('bases', 'prices', 'patterns', 'design'));
    }

    /** POST /customizer/save — AJAX auto-save design state */
    public function save(Request $request): JsonResponse
    {
        $data = $request->validate([
            'base_type'       => 'required|in:pro_match,training,club,premium',
            'primary_color'   => 'required|string|max:7',
            'secondary_color' => 'required|string|max:7',
            'accent_color'    => 'required|string|max:7',
            'pattern'         => 'required|in:hexagon,classic,stripes,diamond,wave,geo',
            'logo_monogram'   => 'nullable|string|max:5',
            'player_name'     => 'nullable|string|max:60',
            'size'            => 'nullable|in:3,4,5',
        ]);

        $data['session_id'] = session()->getId();
        $data['size']       = $data['size'] ?? '5';

        $design = CustomDesign::updateOrCreate(
            ['session_id' => $data['session_id'], 'status' => 'draft'],
            $data
        );

        $design->base_price  = CustomDesign::basePrices()[$design->base_type];
        $design->total_price = $design->calculatePrice();
        $design->save();

        return response()->json([
            'success'     => true,
            'design_id'   => $design->id,
            'total_price' => number_format($design->total_price, 2),
            'base_price'  => number_format($design->base_price,  2),
        ]);
    }

    /** POST /customizer/upload-logo — upload logo PNG/SVG */
    public function uploadLogo(Request $request): JsonResponse
    {
        $request->validate([
            'logo' => 'required|file|mimes:png,svg,jpg,jpeg|max:2048',
        ]);

        $path = $request->file('logo')->store('logos', 'public');

        return response()->json([
            'success'  => true,
            'path'     => $path,
            'url'      => Storage::url($path),
        ]);
    }

    /** POST /customizer/order — place the order */
    public function order(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_email'   => 'required|email|max:255',
            'customer_company' => 'nullable|string|max:255',
            'customer_country' => 'nullable|string|max:100',
            'customer_phone'   => 'nullable|string|max:50',
            'quantity'         => 'required|integer|min:1|max:10000',
            'notes'            => 'nullable|string|max:1000',
            'design_id'        => 'required|exists:custom_designs,id',
        ]);

        $design = CustomDesign::findOrFail($validated['design_id']);

        if (! $design->reference_code) {
            $design->reference_code = $design->generateReference();
            $design->save();
        }

        $order = DesignOrder::create([
            'custom_design_id' => $design->id,
            'customer_name'    => $validated['customer_name'],
            'customer_email'   => $validated['customer_email'],
            'customer_company' => $validated['customer_company'] ?? null,
            'customer_country' => $validated['customer_country'] ?? null,
            'customer_phone'   => $validated['customer_phone']   ?? null,
            'quantity'         => $validated['quantity'],
            'size'             => $design->size,
            'unit_price'       => $design->total_price,
            'total_price'      => $design->total_price * $validated['quantity'],
            'status'           => 'pending',
            'order_reference'  => 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 10)),
            'notes'            => $validated['notes'] ?? null,
        ]);

        $design->update(['status' => 'ordered']);

        return response()->json([
            'success'         => true,
            'order_reference' => $order->order_reference,
            'total'           => number_format($order->total_price, 2),
            'message'         => 'Order placed! Reference: ' . $order->order_reference,
        ]);
    }

    /** GET /customizer/export-mockup — returns mockup data for download */
    public function exportMockup(Request $request): JsonResponse
    {
        $design = CustomDesign::where('session_id', session()->getId())
            ->where('status', 'draft')
            ->latest()
            ->first();

        if (! $design) {
            return response()->json(['success' => false, 'message' => 'No design found.'], 404);
        }

        return response()->json([
            'success' => true,
            'design'  => [
                'base'      => CustomDesign::baseLabels()[$design->base_type],
                'primary'   => $design->primary_color,
                'secondary' => $design->secondary_color,
                'accent'    => $design->accent_color,
                'pattern'   => $design->pattern,
                'monogram'  => $design->logo_monogram,
                'name'      => $design->player_name,
                'price'     => '$' . number_format($design->total_price, 2),
            ],
        ]);
    }
}
