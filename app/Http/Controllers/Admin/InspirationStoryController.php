<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InspirationStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InspirationStoryController extends Controller {
    public function index() {
        $stories = InspirationStory::latest()->get();
        return view('admin.inspiration_stories.index', compact('stories'));
    }

    public function create() {
        return view('admin.inspiration_stories.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'short_description' => 'nullable|string|max:255',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('inspiration', 'public');
        }

        InspirationStory::create($data);
        return redirect()->route('admin.inspiration-stories.index')->with('success', 'Story saved successfully.');
    }

    public function edit(InspirationStory $inspiration_story) {
        return view('admin.inspiration_stories.edit', ['story' => $inspiration_story]);
    }

    public function update(Request $request, InspirationStory $inspiration_story) {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'short_description' => 'nullable|string|max:255',
            'description'       => 'nullable|string',
            'image'             => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($inspiration_story->image) {
                Storage::disk('public')->delete($inspiration_story->image);
            }
            $data['image'] = $request->file('image')->store('inspiration', 'public');
        }

        $inspiration_story->update($data);
        return redirect()->route('admin.inspiration-stories.index')->with('success', 'Story updated successfully.');
    }

    public function destroy(InspirationStory $inspiration_story) {
        if ($inspiration_story->image) {
            Storage::disk('public')->delete($inspiration_story->image);
        }
        $inspiration_story->delete();
        return redirect()->route('admin.inspiration-stories.index')->with('success', 'Story deleted.');
    }
}
