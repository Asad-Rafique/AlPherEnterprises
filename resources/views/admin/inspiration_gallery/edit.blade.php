@extends('admin.layouts.inspiration')
@section('title', 'Edit Gallery Image')
@section('content')
<h1 class="text-xl font-bold text-navy mb-6">Edit Gallery Image</h1>
<form action="{{ route('admin.inspiration-gallery.update', $item) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl border border-gray-100 max-w-2xl space-y-5">
  @csrf @method('PUT')
  <div>
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-input" value="{{ old('title', $item->title) }}">
  </div>
  <div>
    <label class="form-label">Description</label>
    <textarea name="description" rows="3" class="form-input">{{ old('description', $item->description) }}</textarea>
  </div>
  <img src="{{ asset('storage/'.$item->image) }}" class="w-24 h-24 object-cover rounded-lg mb-2">
  <div>
    <label class="form-label">Replace Image</label>
    <input type="file" name="image" class="form-input">
  </div>
  <div class="flex gap-3">
    <button class="btn-gold">Update Image</button>
    <a href="{{ route('admin.inspiration-gallery.index') }}" class="btn-outline">Cancel</a>
  </div>
</form>
@endsection
