@extends('admin.layouts.inspiration')
@section('title', 'Gallery Management')
@section('content')
<div class="flex items-center justify-between mb-6">
  <h1 class="text-xl font-bold text-navy">Inspiration Gallery Management</h1>
  <a href="{{ route('admin.inspiration-gallery.create') }}" class="btn-gold">+ Add Image</a>
</div>
<div class="bg-white rounded-xl border border-gray-100 overflow-x-auto">
  <table class="w-full">
    <thead><tr><th>Image</th><th>Title</th><th>Description</th><th>Actions</th></tr></thead>
    <tbody>
      @forelse($items as $item)
      <tr>
        <td><img src="{{ asset('storage/'.$item->image) }}" class="w-14 h-14 object-cover rounded-lg"></td>
        <td class="font-semibold">{{ $item->title ?? '—' }}</td>
        <td class="text-gray-500">{{ Str::limit($item->description, 60) }}</td>
        <td>
          <div class="flex gap-2">
            <a href="{{ route('admin.inspiration-gallery.edit', $item) }}" class="btn-outline">Edit</a>
            <form action="{{ route('admin.inspiration-gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this image?')">
              @csrf @method('DELETE')
              <button class="btn-danger">Delete</button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="4" class="text-center text-gray-400 py-8">No gallery images yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
