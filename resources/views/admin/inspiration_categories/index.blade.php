@extends('admin.layouts.inspiration')
@section('title', 'Category Management')
@section('content')
<div class="flex items-center justify-between mb-6">
  <h1 class="text-xl font-bold text-navy">Inspiration Category Management</h1>
  <a href="{{ route('admin.inspiration-categories.create') }}" class="btn-gold">+ Add Category</a>
</div>
<div class="bg-white rounded-xl border border-gray-100 overflow-x-auto">
  <table class="w-full">
    <thead><tr><th>Image</th><th>Title</th><th>Description</th><th>Actions</th></tr></thead>
    <tbody>
      @forelse($categories as $c)
      <tr>
        <td>@if($c->image)<img src="{{ asset('storage/'.$c->image) }}" class="w-14 h-14 object-cover rounded-lg">@else —@endif</td>
        <td class="font-semibold">{{ $c->title }}</td>
        <td class="text-gray-500">{{ Str::limit($c->description, 60) }}</td>
        <td>
          <div class="flex gap-2">
            <a href="{{ route('admin.inspiration-categories.edit', $c) }}" class="btn-outline">Edit</a>
            <form action="{{ route('admin.inspiration-categories.destroy', $c) }}" method="POST" onsubmit="return confirm('Delete this category?')">
              @csrf @method('DELETE')
              <button class="btn-danger">Delete</button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="4" class="text-center text-gray-400 py-8">No categories yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
