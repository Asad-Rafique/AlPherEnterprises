<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\QualityTest;
use Illuminate\View\View;

class CertificationController extends Controller
{
    /**
     * Display the Certifications & Compliance page.
     */
    public function index(): View
    {
        $certifications = Certification::where('is_active', 1)
    ->orderBy('sort_order')
    ->get();

$qualityTests = QualityTest::orderBy('sort_order')
    ->get();

        return view('certifications.index', [
            'certifications' => $certifications,
            'qualityTests'   => $qualityTests,
        ]);
    }
}
