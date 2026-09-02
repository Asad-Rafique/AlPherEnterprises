@extends('admin.layouts.inspiration')
@section('title', 'Story Management')
@section('content')
<div class="flex items-center justify-between mb-6">
  <h1 class="text-xl font-bold text-navy">Inspiration Story Management</h1>
  <a href="{{ route('admin.inspiration-stories.create') }}" class="btn-gold">+ Add Story</a>
</div>
<div class="bg-white rounded-xl border border-gray-100 overflow-x-auto">
  <table class="w-full">
    <thead><tr><th>Image</th><th>Title</th><th>Short Description</th><th>Actions</th></tr></thead>
    <tbody>
      @forelse($stories as $story)
      <tr>
        <td>@if($story->image)<img src="{{ asset('storage/'.$story->image) }}" class="w-14 h-14 object-cover rounded-lg">@else —@endif</td>
        <td class="font-semibold">{{ $story->title }}</td>
        <td class="text-gray-500">{{ Str::limit($story->short_description, 60) }}</td>
        <td>
          <div class="flex gap-2">
            <a href="{{ route('admin.inspiration-stories.edit', $story) }}" class="btn-outline">Edit</a>
            <form action="{{ route('admin.inspiration-stories.destroy', $story) }}" method="POST" onsubmit="return confirm('Delete this story?')">
              @csrf @method('DELETE')
              <button class="btn-danger">Delete</button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="4" class="text-center text-gray-400 py-8">No stories yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
