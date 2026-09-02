@extends('admin.layouts.inspiration')
@section('title', 'Craft Process Management')
@section('content')
<div class="flex items-center justify-between mb-6">
  <h1 class="text-xl font-bold text-navy">Craft Process Management</h1>
  <a href="{{ route('admin.craft-processes.create') }}" class="btn-gold">+ Add Step</a>
</div>
<div class="bg-white rounded-xl border border-gray-100 overflow-x-auto">
  <table class="w-full">
    <thead><tr><th>Step #</th><th>Title</th><th>Icon</th><th>Order</th><th>Actions</th></tr></thead>
    <tbody>
      @forelse($processes as $p)
      <tr>
        <td class="font-bold text-gold">{{ str_pad($p->step_number,2,'0',STR_PAD_LEFT) }}</td>
        <td class="font-semibold">{{ $p->title }}</td>
        <td class="text-gray-500">{{ $p->icon ?? '—' }}</td>
        <td>{{ $p->sort_order }}</td>
        <td>
          <div class="flex gap-2">
            <a href="{{ route('admin.craft-processes.edit', $p) }}" class="btn-outline">Edit</a>
            <form action="{{ route('admin.craft-processes.destroy', $p) }}" method="POST" onsubmit="return confirm('Delete this step?')">
              @csrf @method('DELETE')
              <button class="btn-danger">Delete</button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="5" class="text-center text-gray-400 py-8">No craft process steps yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
