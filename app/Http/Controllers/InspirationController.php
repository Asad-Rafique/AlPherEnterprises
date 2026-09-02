<?php
namespace App\Http\Controllers;

use App\Models\InspirationStory;
use App\Models\JourneyTimeline;
use App\Models\CraftProcess;
use App\Models\InspirationCategory;
use App\Models\InspirationGallery;

class InspirationController extends Controller {
    public function index() {
        $story      = InspirationStory::first();
        $journeys   = JourneyTimeline::orderBy('sort_order')->orderBy('year')->get();
        $processes  = CraftProcess::orderBy('sort_order')->orderBy('step_number')->get();
        $categories = InspirationCategory::orderBy('id')->get();
        $gallery    = InspirationGallery::latest()->get();

        return view('frontend.inspiration.index', compact(
            'story', 'journeys', 'processes', 'categories', 'gallery'
        ));
    }
}
