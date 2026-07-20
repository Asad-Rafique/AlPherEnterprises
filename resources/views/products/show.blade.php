@extends('layouts.app')

@section('title', $product->name . ' — Prosphere Football')

@section('content')

{{-- Breadcrumb --}}
<div class="bg-cream border-b border-navy/8">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
    <nav class="flex items-center gap-2 text-xs text-navy/40">
      <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
      <span>/</span>
      <a href="{{ route('gallery.cart.index') }}" class="hover:text-gold transition-colors">Shop</a>
      <span>/</span>
      <a href="{{ route('gallery.cart.index', ['category' => $product->category]) }}" class="hover:text-gold transition-colors">{{ \App\Models\Product::getCategoryLabel($product->category) }}</a>
      <span>/</span>
      <span class="text-navy/70 font-medium">{{ $product->name }}</span>
    </nav>
  </div>
</div>

{{-- Product Detail --}}
<section class="bg-cream py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">

      {{-- Left: Product Image --}}
      <div class="sticky top-20">
        <div class="bg-white rounded-2xl p-10 shadow-sm border border-navy/6 flex items-center justify-center aspect-square relative">
          @if($product->badge)
          <span class="absolute top-4 left-4 badge-{{ $product->badge_color ?? 'new' }} text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wide">{{ $product->badge }}</span>
          @endif

          @if($product->imageUrl)
            <img src="{{ $product->imageUrl }}" alt="{{ $product->name }}" class="w-full max-w-sm h-auto object-contain hover:scale-105 transition-transform duration-500"/>
          @else
            <div class="text-9xl select-none">⚽</div>
          @endif

          {{-- Trust badges --}}
          <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
            <span class="bg-navy/5 text-navy/40 text-xs px-3 py-1.5 rounded-full flex items-center gap-1">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
              Free shipping
            </span>
            <span class="bg-navy/5 text-navy/40 text-xs px-3 py-1.5 rounded-full flex items-center gap-1">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
              30 day returns
            </span>
            <span class="bg-navy/5 text-navy/40 text-xs px-3 py-1.5 rounded-full flex items-center gap-1">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
              2-year warranty
            </span>
          </div>
        </div>
      </div>

      {{-- Right: Product Info --}}
      <div>
        {{-- Category --}}
        <p class="text-xs text-gold font-bold uppercase tracking-widest mb-3">{{ \App\Models\Product::getCategoryLabel($product->category) }}</p>

        {{-- Name --}}
        <h1 class="font-display font-extrabold text-4xl text-navy mb-3">{{ $product->name }}</h1>

        {{-- Stars --}}
        <div class="flex items-center gap-2 mb-5">
          <div class="flex gap-0.5">
            @for($i=1;$i<=5;$i++)
            <svg class="w-4 h-4 {{ $i<=4 ? 'star' : 'text-navy/15' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            @endfor
          </div>
          <span class="text-sm text-navy/40">4.0 (47 reviews)</span>
        </div>

        {{-- Price --}}
        <div class="flex items-baseline gap-3 mb-5">
          <span class="font-display font-extrabold text-4xl text-navy">${{ number_format($product->price, 0) }}</span>
          <span class="text-sm text-navy/30 line-through">${{ number_format($product->price * 1.2, 0) }}</span>
        </div>

        {{-- Description --}}
        <p class="text-navy/60 text-sm leading-relaxed mb-6">
          {{ $product->description ?? 'Custom match footballs crafted from premium PU self-race-stitched panels. Personalize with your logo, club motto, and player frame. Tournament-tested, weather-ready.' }}
        </p>

        {{-- Size selector --}}
        <div class="mb-6">
          <p class="text-xs font-bold text-navy/50 uppercase tracking-widest mb-3">Size</p>
          <div class="flex gap-2">
            @foreach(['3','4','5'] as $sz)
            <button class="w-12 h-12 rounded-xl border-2 {{ $sz == ($product->size ?? '5') ? 'border-gold bg-gold/10 text-gold font-bold' : 'border-navy/10 text-navy/50 hover:border-navy/30' }} text-sm font-semibold transition-all">
              {{ $sz }}
            </button>
            @endforeach
          </div>
        </div>

        {{-- Stock --}}
        @if($product->in_stock)
        <div class="flex items-center gap-2 mb-6">
          <div class="w-2 h-2 rounded-full bg-green-500"></div>
          <span class="text-xs text-green-600 font-semibold">In stock · 30+ available</span>
        </div>
        @else
        <div class="flex items-center gap-2 mb-6">
          <div class="w-2 h-2 rounded-full bg-red-400"></div>
          <span class="text-xs text-red-500 font-semibold">Out of stock</span>
        </div>
        @endif

        {{-- Actions --}}
        <div class="flex gap-3 mb-8">
          {{-- Qty --}}
          <div class="flex items-center border border-navy/10 rounded-xl overflow-hidden">
            <button class="w-10 h-12 flex items-center justify-center text-navy/40 hover:text-navy hover:bg-navy/5 transition-colors text-lg">−</button>
            <span class="w-10 text-center text-sm font-semibold text-navy">1</span>
            <button class="w-10 h-12 flex items-center justify-center text-navy/40 hover:text-navy hover:bg-navy/5 transition-colors text-lg">+</button>
          </div>
          <button class="btn-gold flex-1 flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-bold uppercase tracking-wider">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14"/></svg>
            Add to cart
          </button>
        </div>

        {{-- Customize CTA --}}
        <a href="{{ route('designer') }}"
           class="w-full btn-outline-dark flex items-center justify-center gap-2 py-3.5 rounded-xl text-sm font-bold uppercase tracking-wider mb-6">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
          Send to Customizer
        </a>

        {{-- Specs --}}
        <div class="border-t border-navy/8 pt-6">
          <h3 class="font-display font-bold text-sm text-navy mb-4 uppercase tracking-wider">Specifications</h3>
          <dl class="grid grid-cols-2 gap-y-3 gap-x-8 text-sm">
            <div><dt class="text-navy/40 text-xs">Material</dt><dd class="font-medium text-navy">{{ $product->material ?? 'PU Synthetic' }}</dd></div>
            <div><dt class="text-navy/40 text-xs">Size</dt><dd class="font-medium text-navy">{{ $product->size ?? '5' }} — Standard</dd></div>
            <div><dt class="text-navy/40 text-xs">Category</dt><dd class="font-medium text-navy">{{ \App\Models\Product::getCategoryLabel($product->category) }}</dd></div>
            <div><dt class="text-navy/40 text-xs">Certification</dt><dd class="font-medium text-navy">FIFA Quality</dd></div>
          </dl>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- You may also like --}}
@if($related->count() > 0)
<section class="bg-cream-dark py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="font-display font-extrabold text-2xl text-navy mb-8">You may also like</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
      @foreach($related as $rel)
      <a href="{{ route('products.show', $rel->slug) }}" class="prod-card group">
        @if($rel->badge)
        <div class="relative">
          <span class="absolute top-2 left-2 z-10 badge-{{ $rel->badge_color ?? 'new' }} text-xs font-bold px-2 py-0.5 rounded-full uppercase">{{ $rel->badge }}</span>
        </div>
        @endif
        @if($rel->imageUrl)
          <img src="{{ $rel->imageUrl }}" alt="{{ $rel->name }}" loading="lazy"/>
        @else
          <div class="w-full h-[200px] bg-gradient-to-br from-navy/5 to-gold/5 flex items-center justify-center"><span class="text-5xl">⚽</span></div>
        @endif
        <div class="p-4">
          <p class="text-xs text-navy/40 uppercase tracking-wider mb-1">{{ \App\Models\Product::getCategoryLabel($rel->category) }}</p>
          <h3 class="font-display font-bold text-navy text-sm mb-2 line-clamp-2">{{ $rel->name }}</h3>
          <div class="flex items-center justify-between">
            <span class="font-bold text-navy">${{ number_format($rel->price, 0) }}</span>
            <button class="w-7 h-7 rounded-full bg-gold/10 hover:bg-gold flex items-center justify-center transition-colors" aria-label="Add to cart">
              <svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </button>
          </div>
        </div>
      </a>
      @endforeach
    </div>
  </div>
</section>
@endif

@endsection
