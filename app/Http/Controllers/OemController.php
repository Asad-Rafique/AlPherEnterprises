<?php

namespace App\Http\Controllers;

use App\Models\OemInquiry;
use App\Models\OemCaseStudy;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OemController extends Controller
{
    /** GET /oem  — main OEM & Private Label page */
    public function index()
    {
        $caseStudies = OemCaseStudy::active()->take(6)->get();

        $services = [
            [
                'icon'  => '🏭',
                'title' => 'OEM Manufacturing',
                'desc'  => 'Full production to your technical specs — hides, panels, lining, hardware, stitching.',
            ],
            [
                'icon'  => '🏷️',
                'title' => 'White Label Production',
                'desc'  => 'Sell our proven leather jacket designs under your own brand with zero R&D cost.',
            ],
            [
                'icon'  => '🎨',
                'title' => 'Custom Branding',
                'desc'  => 'Logos, embossed crests, custom labels, neck tags and stitched monograms.',
            ],
            [
                'icon'  => '📦',
                'title' => 'Private Label Packaging',
                'desc'  => 'Retail-ready garment bags, hang-tags, bar codes, multi-language care labels — your brand throughout.',
            ],
        ];

        $specs = [
            ['label' => 'Minimum Order Quantity (MOQ)',  'value' => '300 units per design'],
            ['label' => 'Production Capacity',           'value' => '3,000 jackets / day'],
            ['label' => 'Standard Lead Time',            'value' => '15–25 days post sample approval'],
            ['label' => 'Sample Lead Time',              'value' => '5–7 days'],
            ['label' => 'Payment Terms',                 'value' => '30% advance · 70% before shipment · LC accepted'],
            ['label' => 'Export Documents',              'value' => 'Commercial invoice, packing list, COO, BL/AWB'],
        ];

        $process = [
            ['step'=>'01','title'=>'Brief & NDA',       'desc'=>'Share your brand assets and requirements. We sign NDA on first contact.'],
            ['step'=>'02','title'=>'Design Proof',       'desc'=>'Digital mockup delivered within 24 hours. Unlimited revisions.'],
            ['step'=>'03','title'=>'Physical Sample',    'desc'=>'Sample jacket shipped in 5–7 days for your approval.'],
            ['step'=>'04','title'=>'Production Run',     'desc'=>'Full production begins after sample sign-off. 3,000 jackets/day capacity.'],
            ['step'=>'05','title'=>'QC & Packing',       'desc'=>'Every jacket passes 12-point quality inspection and branded packaging.'],
            ['step'=>'06','title'=>'Export & Delivery',  'desc'=>'Air or sea freight with full export documentation. Door-to-door tracking.'],
        ];

        $benefits = [
            ['icon'=>'🔒','title'=>'NDA on first contact',       'desc'=>'Your designs, client lists and pricing are never disclosed or reused.'],
            ['icon'=>'🎯','title'=>'IP-protected designs',        'desc'=>'We never sell your panel designs to competitors.'],
            ['icon'=>'👤','title'=>'Dedicated account manager',   'desc'=>'One point of contact for design, production and shipping queries.'],
            ['icon'=>'📊','title'=>'Quarterly business reviews',  'desc'=>'Regular performance reports and forward-planning sessions.'],
        ];

        $partnershipTypes = OemInquiry::partnershipTypes();
        $jacketTypes      = OemInquiry::jacketTypes();

        return view('oem.index', compact(
            'caseStudies','services','specs','process','benefits',
            'partnershipTypes','jacketTypes'
        ));
    }

    /** POST /oem/inquiry — submit partnership inquiry (AJAX) */
    public function inquiry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|max:255',
            'company'          => 'nullable|string|max:255',
            'country'          => 'nullable|string|max:100',
            'phone'            => 'nullable|string|max:50',
            'website'          => 'nullable|url|max:255',
            'partnership_type' => 'required|in:white_label,private_label,oem_manufacturing,custom_branding,full_package',
            'jacket_type'      => 'nullable|in:biker,bomber,aviator,trench,varsity,all',
            'annual_volume'    => 'nullable|integer|min:300',
            'first_order_qty'  => 'nullable|integer|min:300',
            'needs_nda'        => 'nullable|boolean',
            'needs_design_help'=> 'nullable|boolean',
            'message'          => 'nullable|string|max:2000',
        ]);

        $inquiry = OemInquiry::create($validated);
        $inquiry->reference_code = $inquiry->generateReference();
        $inquiry->save();

        return response()->json([
            'success'   => true,
            'reference' => $inquiry->reference_code,
            'message'   => 'Partnership inquiry submitted! We\'ll respond within 4 business hours.',
        ]);
    }

    /** GET /oem/case-studies — all case studies (JSON or view) */
    public function caseStudies(): JsonResponse
    {
        $studies = OemCaseStudy::active()->get();
        return response()->json(['success' => true, 'data' => $studies]);
    }
}