@extends('admin.layouts.inspiration')
@section('title', 'Add Story')
@section('content')
<h1 class="text-xl font-bold text-navy mb-6">Add Inspiration Story</h1>
<form action="{{ route('admin.inspiration-stories.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl border border-gray-100 max-w-2xl space-y-5">
  @csrf
  <div>
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-input" value="{{ old('title') }}" required>
  </div>
  <div>
    <label class="form-label">Short Description</label>
    <input type="text" name="short_description" class="form-input" value="{{ old('short_description') }}">
  </div>
  <div>
    <label class="form-label">Description</label>
    <textarea name="description" rows="5" class="form-input">{{ old('description') }}</textarea>
  </div>
  <div>
    <label class="form-label">Image</label>
    <input type="file" name="image" class="form-input">
  </div>
  <div class="flex gap-3">
    <button class="btn-gold">Save Story</button>
    <a href="{{ route('admin.inspiration-stories.index') }}" class="btn-outline">Cancel</a>
  </div>
</form>
@endsection
