@extends('layouts.app')
@section('title', 'All Products — Prosphere Football')
@section('content')

<section class="bg-cream py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between mb-8">
      <div>
        <p class="text-xs text-gold font-semibold uppercase tracking-widest mb-1.5">
          {{ $category ? \App\Models\Product::getCategoryLabel($category) : 'All Products' }}
        </p>
        <h1 class="font-display font-extrabold text-3xl text-navy">Football Collections</h1>
      </div>
      <span class="text-sm text-navy/40">{{ $products->total() }} products</span>
    </div>

    {{-- Category Filter --}}
    <div class="flex flex-wrap gap-2 mb-8">
      <a href="{{ route('products.index') }}"
         class="px-4 py-2 rounded-full text-xs font-semibold uppercase tracking-wider transition-all {{ !$category ? 'bg-navy text-white' : 'bg-white border border-navy/10 text-navy/50 hover:border-gold' }}">
        All
      </a>
      @foreach($categories as $cat)
      <a href="{{ route('products.index', ['category' => $cat]) }}"
         class="px-4 py-2 rounded-full text-xs font-semibold uppercase tracking-wider transition-all {{ $category === $cat ? 'bg-navy text-white' : 'bg-white border border-navy/10 text-navy/50 hover:border-gold' }}">
        {{ \App\Models\Product::getCategoryLabel($cat) }}
      </a>
      @endforeach
    </div>

    @if($products->count() > 0)
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 mb-10">
      @foreach($products as $product)
      <a href="{{ route('products.show', $product->slug) }}" class="prod-card group">
        @if($product->badge)
        <div class="relative">
          <span class="absolute top-2 left-2 z-10 badge-{{ $product->badge_color ?? 'new' }} text-xs font-bold px-2 py-0.5 rounded-full uppercase">{{ $product->badge }}</span>
        </div>
        @endif
        @if($product->imageUrl)
          <img src="{{ $product->imageUrl }}" alt="{{ $product->name }}" loading="lazy"/>
        @else
          <div class="w-full h-[200px] bg-gradient-to-br from-navy/5 to-gold/5 flex items-center justify-center"><span class="text-6xl">⚽</span></div>
        @endif
        <div class="p-4">
          <p class="text-xs text-navy/40 uppercase tracking-wider mb-1">{{ \App\Models\Product::getCategoryLabel($product->category) }}</p>
          <h3 class="font-display font-bold text-navy text-sm mb-2 line-clamp-2">{{ $product->name }}</h3>
          <div class="flex items-center justify-between">
            <span class="font-bold text-navy">${{ number_format($product->price, 0) }}</span>
            <button class="w-7 h-7 rounded-full bg-gold/10 hover:bg-gold flex items-center justify-center transition-colors">
              <svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </button>
          </div>
        </div>
      </a>
      @endforeach
    </div>
    {{ $products->links() }}
    @else
    <div class="text-center py-24 bg-white rounded-2xl border border-navy/5">
      <div class="text-7xl mb-4">⚽</div>
      <p class="text-navy/40">No products found{{ $category ? ' in this category' : '' }}.</p>
    </div>
    @endif
  </div>
</section>
@endsection
