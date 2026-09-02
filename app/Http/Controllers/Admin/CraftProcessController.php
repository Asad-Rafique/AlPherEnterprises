<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CraftProcess;
use Illuminate\Http\Request;

class CraftProcessController extends Controller {
    public function index() {
        $processes = CraftProcess::orderBy('sort_order')->orderBy('step_number')->get();
        return view('admin.craft_processes.index', compact('processes'));
    }

    public function create() {
        return view('admin.craft_processes.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'step_number' => 'required|integer',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:255',
            'sort_order'  => 'nullable|integer',
        ]);

        CraftProcess::create($data);
        return redirect()->route('admin.craft-processes.index')->with('success', 'Craft process saved.');
    }

    public function edit(CraftProcess $craft_process) {
        return view('admin.craft_processes.edit', ['process' => $craft_process]);
    }

    public function update(Request $request, CraftProcess $craft_process) {
        $data = $request->validate([
            'step_number' => 'required|integer',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:255',
            'sort_order'  => 'nullable|integer',
        ]);

        $craft_process->update($data);
        return redirect()->route('admin.craft-processes.index')->with('success', 'Craft process updated.');
    }

    public function destroy(CraftProcess $craft_process) {
        $craft_process->delete();
        return redirect()->route('admin.craft-processes.index')->with('success', 'Craft process deleted.');
    }
}
