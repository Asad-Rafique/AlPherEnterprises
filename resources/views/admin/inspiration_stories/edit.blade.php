@extends('admin.layouts.inspiration')
@section('title', 'Edit Story')
@section('content')
<h1 class="text-xl font-bold text-navy mb-6">Edit Inspiration Story</h1>
<form action="{{ route('admin.inspiration-stories.update', $story) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl border border-gray-100 max-w-2xl space-y-5">
  @csrf @method('PUT')
  <div>
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-input" value="{{ old('title', $story->title) }}" required>
  </div>
  <div>
    <label class="form-label">Short Description</label>
    <input type="text" name="short_description" class="form-input" value="{{ old('short_description', $story->short_description) }}">
  </div>
  <div>
    <label class="form-label">Description</label>
    <textarea name="description" rows="5" class="form-input">{{ old('description', $story->description) }}</textarea>
  </div>
  @if($story->image)
  <img src="{{ asset('storage/'.$story->image) }}" class="w-24 h-24 object-cover rounded-lg mb-2">
  @endif
  <div>
    <label class="form-label">Replace Image</label>
    <input type="file" name="image" class="form-input">
  </div>
  <div class="flex gap-3">
    <button class="btn-gold">Update Story</button>
    <a href="{{ route('admin.inspiration-stories.index') }}" class="btn-outline">Cancel</a>
  </div>
</form>
@endsection
