@extends('layouts.app')

@section('title','Shop All Footballs — KickCraft')

@push('head')
<style>
  .img-skeleton{background:linear-gradient(90deg,#f0ede6 25%,#e8e4dc 50%,#f0ede6 75%);background-size:200% 100%;animation:shimmer 1.4s infinite}
  @keyframes shimmer{0%{background-position:200% 0}100%{background-position:-200% 0}}
  .filter-chip{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:100px;font-size:11.5px;font-weight:600;border:1.5px solid rgba(0,0,0,.1);color:#666;background:#fff;cursor:pointer;transition:all .15s;white-space:nowrap;text-decoration:none}
  .filter-chip:hover{border-color:#C9972A;color:#C9972A}
  .filter-chip.active{background:#1B2035;color:#fff;border-color:#1B2035}
  .sort-select{appearance:none;background:#fff url("data:image/svg+xml;charset=utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><path fill='%23666' d='M8 10L4 6h8z'/></svg>") no-repeat right 10px center;background-size:12px;padding:8px 32px 8px 12px;border:1.5px solid rgba(0,0,0,.1);border-radius:8px;font-size:13px;font-weight:500;color:#333;cursor:pointer;outline:none}
  .sort-select:focus{border-color:#C9972A}
</style>
@endpush

@section('content')

<div class="max-w-7xl mx-auto px-5 pt-8 pb-16">

  {{-- Page Header --}}
  <div class="mb-6">
    <h1 class="font-display font-extrabold text-3xl text-navy">Every football, one place</h1>
    <p class="text-sm text-gray-400 mt-1">{{ $totalCount }} customisable footballs ready to design</p>
  </div>

  {{-- Search + Sort Bar --}}
  <div class="flex flex-col sm:flex-row gap-3 mb-5">

    {{-- Search --}}
    <form method="GET" action="{{ route('shop') }}" class="relative flex-1 max-w-xs">
      <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products..."
             class="search-box w-full pl-9"
             style="width:100%;max-width:100%"/>
    </form>

    {{-- Sort --}}
    <form method="GET" action="{{ route('shop') }}" id="sort-form">
      @if(request('q'))   <input type="hidden" name="q"        value="{{ request('q') }}">@endif
      @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}">@endif
      <select name="sort" class="sort-select" onchange="document.getElementById('sort-form').submit()">
        <option value="featured"   {{ request('sort','featured')==='featured'   ? 'selected' : '' }}>Featured</option>
        <option value="newest"     {{ request('sort')==='newest'     ? 'selected' : '' }}>Newest</option>
        <option value="price_asc"  {{ request('sort')==='price_asc'  ? 'selected' : '' }}>Price: Low → High</option>
        <option value="price_desc" {{ request('sort')==='price_desc' ? 'selected' : '' }}>Price: High → Low</option>
        <option value="rating"     {{ request('sort')==='rating'     ? 'selected' : '' }}>Top Rated</option>
      </select>
    </form>
  </div>

  {{-- Category Filters --}}
  <div class="flex flex-wrap gap-2 mb-7">
    <a href="{{ route('shop', array_merge(request()->except('category','page'), [])) }}"
       class="filter-chip {{ !request('category') ? 'active' : '' }}">
      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      All
    </a>
    @foreach($categories as $key => $label)
    <a href="{{ route('shop', array_merge(request()->except('category','page'), ['category' => $key])) }}"
       class="filter-chip {{ request('category')===$key ? 'active' : '' }}">
      {{ $label }}
    </a>
    @endforeach
  </div>

  {{-- Product Grid --}}
  @if($products->count() > 0)
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mb-10" id="products-grid">
    @foreach($products as $product)
    <div class="prod-card group relative">

      {{-- Badge --}}
      @if($product->badge)
      <span class="absolute top-3 left-3 z-10 badge-{{ strtolower($product->badge) }} text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wide">
        {{ $product->badge }}
      </span>
      @endif

      {{-- Customizable tag --}}
      @if($product->is_customizable)
      <span class="absolute top-3 right-3 z-10 tag-customizable">CUSTOMISABLE</span>
      @endif

      {{-- Image → click to product detail --}}
      <a href="{{ route('products.show', $product->slug) }}" class="block overflow-hidden">
        @if($product->image_url)
          <img src="{{ $product->image_url }}"
               alt="{{ $product->name }}"
               loading="lazy"
               class="w-full h-[200px] object-contain bg-[#F8F6F0] p-5 transition-transform duration-300 group-hover:scale-105"
               onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'w-full h-[200px] bg-gradient-to-br from-navy/5 to-gold/10 flex items-center justify-center text-5xl\'>⚽</div>'"/>
        @else
          <div class="w-full h-[200px] bg-gradient-to-br from-navy/5 to-gold/10 flex items-center justify-center text-5xl">⚽</div>
        @endif
      </a>

      {{-- Quick Add (slides up on hover) --}}
      <div class="quick-add">
        <button onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', '{{ $product->image_url }}', {{ $product->price }})"
                class="w-full text-white text-xs font-bold uppercase tracking-wider py-2 flex items-center justify-center gap-2 hover:text-gold transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14"/></svg>
          Add to Cart
        </button>
      </div>

      {{-- Info --}}
      <div class="p-4">
        {{-- Series tag --}}
        <div class="flex items-center gap-1.5 mb-1.5">
          @php
            $tagClass = match($product->category) {
              'match','tournament' => 'tag-match',
              'training','academy' => 'tag-training',
              'premium' => 'tag-premium',
              default => 'tag-customizable',
            };
          @endphp
          <span class="tag-customizable {{ $tagClass }} text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wide">
            {{ strtoupper(\App\Models\Product::categories()[$product->category] ?? $product->category) }}
          </span>
          @if($product->series)
          <span class="text-[10px] text-gray-400 font-medium">{{ $product->series }}</span>
          @endif
        </div>

        {{-- Name --}}
        <a href="{{ route('products.show', $product->slug) }}" class="block font-display font-bold text-navy text-[14px] leading-snug mb-2 hover:text-gold transition-colors line-clamp-2">
          {{ $product->name }}
        </a>

        {{-- Stars + reviews --}}
        <div class="flex items-center gap-1.5 mb-3">
          <div class="stars">
            @for($s=1; $s<=5; $s++){{ $s <= round($product->rating) ? '★' : '☆' }}@endfor
          </div>
          <span class="text-[11px] text-gray-400">{{ number_format($product->rating,1) }}
            <span class="text-gray-300">({{ $product->review_count }})</span>
          </span>
        </div>

        {{-- Price + Add btn --}}
        <div class="flex items-center justify-between">
          <div>
            <span class="font-display font-extrabold text-navy text-[16px]">${{ number_format($product->price, 0) }}</span>
            @if($product->original_price)
            <span class="text-[11px] text-gray-400 line-through ml-1">${{ number_format($product->original_price, 0) }}</span>
            @endif
          </div>
          <button onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', '{{ $product->image_url }}', {{ $product->price }})"
                  class="w-8 h-8 rounded-full bg-navy flex items-center justify-center hover:bg-gold transition-colors shrink-0"
                  aria-label="Add to cart">
            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          </button>
        </div>
      </div>
    </div>
    @endforeach
  </div>

  {{-- Pagination --}}
  @if($products->hasPages())
  <div class="flex items-center justify-center gap-2 mt-4">
    {{-- Prev --}}
    @if($products->onFirstPage())
      <span class="page-btn opacity-40 cursor-not-allowed">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
      </span>
    @else
      <a href="{{ $products->previousPageUrl() }}" class="page-btn">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
      </a>
    @endif

    {{-- Page numbers --}}
    @foreach($products->getUrlRange(max(1,$products->currentPage()-2), min($products->lastPage(),$products->currentPage()+2)) as $page => $url)
      <a href="{{ $url }}" class="page-btn {{ $page === $products->currentPage() ? 'active' : '' }}">{{ $page }}</a>
    @endforeach

    {{-- Next --}}
    @if($products->hasMorePages())
      <a href="{{ $products->nextPageUrl() }}" class="page-btn">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
      </a>
    @else
      <span class="page-btn opacity-40 cursor-not-allowed">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
      </span>
    @endif
  </div>
  <p class="text-center text-xs text-gray-400 mt-3">
    Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} products
  </p>
  @endif

  @else
  {{-- Empty state --}}
  <div class="text-center py-24 bg-white rounded-2xl border border-gray-100">
    <div class="text-7xl mb-5">⚽</div>
    <h2 class="font-display font-bold text-navy text-xl mb-2">No products found</h2>
    <p class="text-gray-400 mb-6">Try a different search or filter.</p>
    <a href="{{ route('shop') }}" class="btn-dark px-6 py-3 rounded-xl text-sm uppercase tracking-wider inline-block">Clear filters</a>
  </div>
  @endif

</div>
@endsection
