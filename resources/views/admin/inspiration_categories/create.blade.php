@extends('admin.layouts.inspiration')
@section('title', 'Add Category')
@section('content')
<h1 class="text-xl font-bold text-navy mb-6">Add Inspiration Category</h1>
<form action="{{ route('admin.inspiration-categories.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl border border-gray-100 max-w-2xl space-y-5">
  @csrf
  <div>
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-input" value="{{ old('title') }}" required>
  </div>
  <div>
    <label class="form-label">Description</label>
    <textarea name="description" rows="4" class="form-input">{{ old('description') }}</textarea>
  </div>
  <div>
    <label class="form-label">Image</label>
    <input type="file" name="image" class="form-input">
  </div>
  <div class="flex gap-3">
    <button class="btn-gold">Save Category</button>
    <a href="{{ route('admin.inspiration-categories.index') }}" class="btn-outline">Cancel</a>
  </div>
</form>
@endsection
