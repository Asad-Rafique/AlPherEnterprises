@extends('layouts.app')
@section('title', 'My Dashboard — Prosphere Football')
@section('content')

<main class="max-w-7xl mx-auto px-5 py-10">

  {{-- Header --}}
  <div class="flex items-center justify-between flex-wrap gap-4 mb-8">
    <div class="flex items-center gap-3">
      <div class="w-11 h-11 rounded-full bg-navy flex items-center justify-center shrink-0">
        <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
      </div>
      <div>
        <p class="text-[11px] font-black text-gold uppercase tracking-widest mb-0.5">Welcome back</p>
        <h1 class="font-display font-black text-navy text-2xl">{{ $user->name }}</h1>
      </div>
    </div>
    <a href="{{ route('designer') }}" class="btn-navy px-5 py-2.5 rounded-xl text-sm font-display font-black inline-flex items-center gap-2">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
      Design new ball
    </a>
  </div>

  {{-- Stat cards --}}
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
    $stats = [
      ['icon'=>'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z', 'value'=>$orders->count(), 'label'=>'Orders'],
      ['icon'=>'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'value'=>$inTransitCount, 'label'=>'In Transit'],
      ['icon'=>'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'value'=>$wishlist->count(), 'label'=>'Wishlist'],
      ['icon'=>'M9 13h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'value'=>$savedDesigns->count(), 'label'=>'Saved Designs'],
    ];
    @endphp
    @foreach($stats as $s)
    <div class="bg-white rounded-2xl border border-gray-100 p-5">
      <div class="w-9 h-9 rounded-lg bg-gold/10 flex items-center justify-center mb-3">
        <svg class="w-4.5 h-4.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s['icon'] }}"/></svg>
      </div>
      <p class="font-display font-black text-navy text-2xl">{{ $s['value'] }}</p>
      <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-0.5">{{ $s['label'] }}</p>
    </div>
    @endforeach
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Order history --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 p-6">
      <div class="flex items-center justify-between mb-5">
        <h2 class="font-display font-black text-navy text-lg">Order history</h2>
        <a href="#" class="text-xs font-black text-gold hover:text-gold/70 uppercase tracking-wider">Export CSV</a>
      </div>

      @if($orders->isEmpty())
      <p class="text-sm text-gray-400 text-center py-10">No orders yet.</p>
      @else
      <div class="space-y-1">
        @foreach($orders as $order)
        <div class="flex items-center justify-between gap-4 py-3.5 border-b border-gray-50 last:border-0">
          <div class="min-w-0">
            <p class="text-sm font-black text-navy">{{ $order->order_number }}</p>
            <p class="text-xs text-gray-400 font-medium mt-0.5">{{ $order->created_at->format('M d, Y') }} &middot; {{ $order->items->sum('quantity') }} items</p>
          </div>
          <span class="text-[10px] font-black uppercase tracking-wide px-2.5 py-1 rounded-full shrink-0
            {{ $order->status === 'delivered' ? 'bg-green-50 text-green-600' : ($order->status === 'in_production' ? 'bg-gold/10 text-gold' : 'bg-blue-50 text-blue-600') }}">
            {{ str_replace('_',' ', $order->status) }}
          </span>
          <span class="font-display font-black text-navy text-sm shrink-0 w-16 text-right">${{ number_format($order->total,0) }}</span>
          <a href="#" class="w-8 h-8 rounded-lg hover:bg-gold/10 flex items-center justify-center text-navy/40 hover:text-gold transition-colors shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
          </a>
        </div>
        @endforeach
      </div>
      @endif
    </div>

    {{-- Right column --}}
    <div class="space-y-6">

      {{-- Saved designs --}}
      <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-4">
          <h2 class="font-display font-black text-navy text-base">Saved designs</h2>
          <a href="#" class="text-xs font-black text-gold hover:text-gold/70 uppercase tracking-wider">Manage</a>
        </div>
        @if($savedDesigns->isEmpty())
        <p class="text-sm text-gray-400 text-center py-6">No saved designs yet.</p>
        @else
        <div class="grid grid-cols-2 gap-3">
          @foreach($savedDesigns->take(4) as $design)
          <div class="rounded-xl overflow-hidden bg-cream-dark aspect-square">
            <img src="{{ asset($design->image) }}" alt="{{ $design->name }}" class="w-full h-full object-contain p-2"/>
          </div>
          @endforeach
        </div>
        @endif
      </div>

      {{-- Wishlist --}}
      <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-4">
          <h2 class="font-display font-black text-navy text-base">Wishlist</h2>
          <a href="#" class="text-xs font-black text-gold hover:text-gold/70 uppercase tracking-wider">Manage</a>
        </div>
        @if($wishlist->isEmpty())
        <p class="text-sm text-gray-400 text-center py-6">Your wishlist is empty.</p>
        @else
        <div class="space-y-3">
          @foreach($wishlist as $item)
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-cream-dark overflow-hidden shrink-0">
              <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-contain p-1"/>
            </div>
            <span class="text-sm font-bold text-navy flex-1 truncate">{{ $item->product->name }}</span>
            <span class="text-sm font-black text-navy shrink-0">${{ number_format($item->product->price,0) }}</span>
          </div>
          @endforeach
        </div>
        @endif
      </div>
    </div>
  </div>
</main>
@endsection