@extends('admin.layouts.inspiration')
@section('title', 'Edit Timeline Entry')
@section('content')
<h1 class="text-xl font-bold text-navy mb-6">Edit Journey Timeline Entry</h1>
<form action="{{ route('admin.journey-timelines.update', $timeline) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl border border-gray-100 max-w-2xl space-y-5">
  @csrf @method('PUT')
  <div class="grid grid-cols-2 gap-4">
    <div>
      <label class="form-label">Year</label>
      <input type="text" name="year" class="form-input" value="{{ old('year', $timeline->year) }}" required>
    </div>
    <div>
      <label class="form-label">Sort Order</label>
      <input type="number" name="sort_order" class="form-input" value="{{ old('sort_order', $timeline->sort_order) }}">
    </div>
  </div>
  <div>
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-input" value="{{ old('title', $timeline->title) }}" required>
  </div>
  <div>
    <label class="form-label">Description</label>
    <textarea name="description" rows="4" class="form-input">{{ old('description', $timeline->description) }}</textarea>
  </div>
  @if($timeline->image)
  <img src="{{ asset('storage/'.$timeline->image) }}" class="w-24 h-24 object-cover rounded-lg mb-2">
  @endif
  <div>
    <label class="form-label">Replace Image</label>
    <input type="file" name="image" class="form-input">
  </div>
  <div class="flex gap-3">
    <button class="btn-gold">Update Entry</button>
    <a href="{{ route('admin.journey-timelines.index') }}" class="btn-outline">Cancel</a>
  </div>
</form>
@endsection
