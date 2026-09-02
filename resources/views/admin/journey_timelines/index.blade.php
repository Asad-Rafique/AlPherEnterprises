@extends('admin.layouts.inspiration')
@section('title', 'Timeline Management')
@section('content')
<div class="flex items-center justify-between mb-6">
  <h1 class="text-xl font-bold text-navy">Journey Timeline Management</h1>
  <a href="{{ route('admin.journey-timelines.create') }}" class="btn-gold">+ Add Timeline Entry</a>
</div>
<div class="bg-white rounded-xl border border-gray-100 overflow-x-auto">
  <table class="w-full">
    <thead><tr><th>Image</th><th>Year</th><th>Title</th><th>Order</th><th>Actions</th></tr></thead>
    <tbody>
      @forelse($timelines as $t)
      <tr>
        <td>@if($t->image)<img src="{{ asset('storage/'.$t->image) }}" class="w-14 h-14 object-cover rounded-lg">@else —@endif</td>
        <td class="font-bold text-gold">{{ $t->year }}</td>
        <td class="font-semibold">{{ $t->title }}</td>
        <td>{{ $t->sort_order }}</td>
        <td>
          <div class="flex gap-2">
            <a href="{{ route('admin.journey-timelines.edit', $t) }}" class="btn-outline">Edit</a>
            <form action="{{ route('admin.journey-timelines.destroy', $t) }}" method="POST" onsubmit="return confirm('Delete this entry?')">
              @csrf @method('DELETE')
              <button class="btn-danger">Delete</button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="5" class="text-center text-gray-400 py-8">No timeline entries yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
