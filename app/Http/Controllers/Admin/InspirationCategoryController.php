<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InspirationCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InspirationCategoryController extends Controller {
    public function index() {
        $categories = InspirationCategory::latest()->get();
        return view('admin.inspiration_categories.index', compact('categories'));
    }

    public function create() {
        return view('admin.inspiration_categories.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('inspiration', 'public');
        }

        InspirationCategory::create($data);
        return redirect()->route('admin.inspiration-categories.index')->with('success', 'Category saved.');
    }

    public function edit(InspirationCategory $inspiration_category) {
        return view('admin.inspiration_categories.edit', ['category' => $inspiration_category]);
    }

    public function update(Request $request, InspirationCategory $inspiration_category) {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            if ($inspiration_category->image) {
                Storage::disk('public')->delete($inspiration_category->image);
            }
            $data['image'] = $request->file('image')->store('inspiration', 'public');
        }

        $inspiration_category->update($data);
        return redirect()->route('admin.inspiration-categories.index')->with('success', 'Category updated.');
    }

    public function destroy(InspirationCategory $inspiration_category) {
        if ($inspiration_category->image) {
            Storage::disk('public')->delete($inspiration_category->image);
        }
        $inspiration_category->delete();
        return redirect()->route('admin.inspiration-categories.index')->with('success', 'Category deleted.');
    }
}
