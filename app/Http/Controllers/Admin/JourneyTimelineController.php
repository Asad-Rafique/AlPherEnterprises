<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JourneyTimeline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JourneyTimelineController extends Controller {
    public function index() {
        $timelines = JourneyTimeline::orderBy('sort_order')->orderBy('year')->get();
        return view('admin.journey_timelines.index', compact('timelines'));
    }

    public function create() {
        return view('admin.journey_timelines.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'year'        => 'required|string|max:20',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order'  => 'nullable|integer',
            'image'       => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('inspiration', 'public');
        }

        JourneyTimeline::create($data);
        return redirect()->route('admin.journey-timelines.index')->with('success', 'Timeline entry saved.');
    }

    public function edit(JourneyTimeline $journey_timeline) {
        return view('admin.journey_timelines.edit', ['timeline' => $journey_timeline]);
    }

    public function update(Request $request, JourneyTimeline $journey_timeline) {
        $data = $request->validate([
            'year'        => 'required|string|max:20',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order'  => 'nullable|integer',
            'image'       => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($journey_timeline->image) {
                Storage::disk('public')->delete($journey_timeline->image);
            }
            $data['image'] = $request->file('image')->store('inspiration', 'public');
        }

        $journey_timeline->update($data);
        return redirect()->route('admin.journey-timelines.index')->with('success', 'Timeline entry updated.');
    }

    public function destroy(JourneyTimeline $journey_timeline) {
        if ($journey_timeline->image) {
            Storage::disk('public')->delete($journey_timeline->image);
        }
        $journey_timeline->delete();
        return redirect()->route('admin.journey-timelines.index')->with('success', 'Timeline entry deleted.');
    }
}
