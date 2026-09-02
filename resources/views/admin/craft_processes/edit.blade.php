@extends('admin.layouts.inspiration')
@section('title', 'Edit Craft Process Step')
@section('content')
<h1 class="text-xl font-bold text-navy mb-6">Edit Craft Process Step</h1>
<form action="{{ route('admin.craft-processes.update', $process) }}" method="POST" class="bg-white p-6 rounded-xl border border-gray-100 max-w-2xl space-y-5">
  @csrf @method('PUT')
  <div class="grid grid-cols-2 gap-4">
    <div>
      <label class="form-label">Step Number</label>
      <input type="number" name="step_number" class="form-input" value="{{ old('step_number', $process->step_number) }}" required>
    </div>
    <div>
      <label class="form-label">Sort Order</label>
      <input type="number" name="sort_order" class="form-input" value="{{ old('sort_order', $process->sort_order) }}">
    </div>
  </div>
  <div>
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-input" value="{{ old('title', $process->title) }}" required>
  </div>
  <div>
    <label class="form-label">Description</label>
    <textarea name="description" rows="4" class="form-input">{{ old('description', $process->description) }}</textarea>
  </div>
  <div>
    <label class="form-label">Icon</label>
    <input type="text" name="icon" class="form-input" value="{{ old('icon', $process->icon) }}">
  </div>
  <div class="flex gap-3">
    <button class="btn-gold">Update Step</button>
    <a href="{{ route('admin.craft-processes.index') }}" class="btn-outline">Cancel</a>
  </div>
</form>
@endsection
