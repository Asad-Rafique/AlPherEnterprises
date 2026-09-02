<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InspirationGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InspirationGalleryController extends Controller {
    public function index() {
        $items = InspirationGallery::latest()->get();
        return view('admin.inspiration_gallery.index', compact('items'));
    }

    public function create() {
        return view('admin.inspiration_gallery.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'required|image|max:4096',
        ]);

        $data['image'] = $request->file('image')->store('inspiration', 'public');

        InspirationGallery::create($data);
        return redirect()->route('admin.inspiration-gallery.index')->with('success', 'Gallery image added.');
    }

    public function edit(InspirationGallery $inspiration_gallery) {
        return view('admin.inspiration_gallery.edit', ['item' => $inspiration_gallery]);
    }

    public function update(Request $request, InspirationGallery $inspiration_gallery) {
        $data = $request->validate([
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($inspiration_gallery->image);
            $data['image'] = $request->file('image')->store('inspiration', 'public');
        }

        $inspiration_gallery->update($data);
        return redirect()->route('admin.inspiration-gallery.index')->with('success', 'Gallery image updated.');
    }

    public function destroy(InspirationGallery $inspiration_gallery) {
        Storage::disk('public')->delete($inspiration_gallery->image);
        $inspiration_gallery->delete();
        return redirect()->route('admin.inspiration-gallery.index')->with('success', 'Gallery image deleted.');
    }
}
