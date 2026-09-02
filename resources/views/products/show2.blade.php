@extends('layouts.app')

@section('title', $product->name . ' — legacy leathers')

@section('content')

<div class="max-w-7xl mx-auto px-5">

  {{-- Breadcrumb --}}
  <nav class="flex items-center gap-2 py-4 text-xs text-gray-400">
    <a href="{{ route('shop') }}" class="hover:text-gold transition-colors">Shop</a>
    <span>/</span>
    <a href="{{ route('shop', ['category' => $product->category]) }}" class="hover:text-gold transition-colors capitalize">{{ \App\Models\Product::categories()[$product->category] ?? $product->category }}</a>
    <span>/</span>
    <span class="text-navy font-medium">{{ $product->name }}</span>
  </nav>

  {{-- Product Section --}}
  <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden mb-10">
    <div class="grid grid-cols-1 lg:grid-cols-2">

      {{-- LEFT: Image --}}
      <div class="relative bg-[#F8F6F2] flex items-center justify-center p-10 min-h-[360px]">

        {{-- Badges --}}
        @if($product->badge)
        <span class="absolute top-5 left-5 badge-{{ strtolower($product->badge) }} text-[10px] font-extrabold px-3 py-1.5 rounded-full uppercase tracking-wider">{{ $product->badge }}</span>
        @endif
        @if($product->is_customizable)
        <span class="absolute top-5 right-5 tag-customizable text-[10px] font-bold px-2.5 py-1 rounded uppercase">CUSTOMISABLE</span>
        @endif

        {{-- Main Image --}}
        @if($product->image_url)
          <img src="{{ $product->image_url ?? '/images/default-ball01.jpg' }}"
               alt="{{ $product->name }}"
               class="w-72 h-72 object-contain drop-shadow-xl hover:scale-105 transition-transform duration-500"
               onerror="this.onerror=null;this.innerHTML='<div class=text-9xl>⚽</div>'"/>
        @else
          <div class="text-9xl select-none">⚽</div>
        @endif

        {{-- Bottom tags --}}
        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-2">
          <span class="bg-white/80 backdrop-blur text-gray-500 text-[10px] font-semibold px-3 py-1.5 rounded-full border border-gray-100">3D PREVIEW</span>
          <span class="bg-white/80 backdrop-blur text-gray-500 text-[10px] font-semibold px-3 py-1.5 rounded-full border border-gray-100">AUTO-ROTATION</span>
        </div>
      </div>

      {{-- RIGHT: Info --}}
      <div class="p-8 lg:p-10 flex flex-col justify-center">

        {{-- Category + Series --}}
        <p class="text-xs font-extrabold text-gold uppercase tracking-widest mb-3">
          {{ strtoupper(\App\Models\Product::categories()[$product->category] ?? $product->category) }}
        </p>

        {{-- Name --}}
        <h1 class="font-display font-extrabold text-3xl text-navy mb-3">{{ $product->name }}</h1>

        {{-- Stars --}}
        <div class="flex items-center gap-2 mb-4">
          <div class="stars text-sm">
            @for($s=1;$s<=5;$s++){{ $s<=round($product->rating)?'★':'☆' }}@endfor
          </div>
          <span class="text-sm text-gray-500">{{ number_format($product->rating,1) }}</span>
          <span class="text-sm text-gray-400">· {{ $product->review_count }} reviews</span>
        </div>

        {{-- Price --}}
        <div class="flex items-baseline gap-3 mb-5">
          <span class="font-display font-extrabold text-4xl text-navy">${{ number_format($product->price,0) }}</span>
          @if($product->original_price)
          <span class="text-lg text-gray-300 line-through">${{ number_format($product->original_price,0) }}</span>
          @if($product->discount_percent)
          <span class="bg-red-50 text-red-500 text-xs font-bold px-2 py-1 rounded-full">-{{ $product->discount_percent }}%</span>
          @endif
          @endif
        </div>

        {{-- Description --}}
        <p class="text-gray-500 text-sm leading-relaxed mb-6">
          {{ $product->description ?? 'Custom match footballs crafted from premium PU with hand-stitched panels. Personalize with your logo, club colors, and player name. Tournament-tested, weather-ready.' }}
        </p>

        {{-- Stock --}}
        @if($product->in_stock)
        <div class="flex items-center gap-2 mb-5">
          <div class="flex items-center gap-1.5 bg-green-50 text-green-700 text-xs font-semibold px-3 py-1.5 rounded-full">
            <div class="w-1.5 h-1.5 rounded-full bg-green-500"></div>
            In stock · {{ $product->stock_count }} available
          </div>
        </div>
        @else
        <div class="flex items-center gap-2 mb-5">
          <span class="bg-red-50 text-red-500 text-xs font-semibold px-3 py-1.5 rounded-full">Out of stock</span>
        </div>
        @endif

        {{-- Qty + Add to Cart --}}
        <div class="flex items-center gap-3 mb-4">
          {{-- Qty selector --}}
          <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
            <button id="qty-dec" onclick="changeQty(-1)" class="w-10 h-12 flex items-center justify-center text-gray-400 hover:text-navy hover:bg-gray-50 transition-colors text-lg font-light">−</button>
            <input id="qty-input" type="number" value="1" min="1" max="50"
                   class="w-12 h-12 text-center text-sm font-semibold text-navy border-none outline-none"/>
            <button id="qty-inc" onclick="changeQty(1)" class="w-10 h-12 flex items-center justify-center text-gray-400 hover:text-navy hover:bg-gray-50 transition-colors text-lg font-light">+</button>
          </div>

          {{-- Add to Cart --}}
          <button id="add-cart-btn"
                  onclick="addToCartFromDetail({{ $product->id }}, '{{ addslashes($product->name) }}', '{{ $product->image_url }}', {{ $product->price }})"
                  class="btn-dark flex-1 py-3.5 rounded-xl text-sm font-bold uppercase tracking-wider flex items-center justify-center gap-2">
            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14"/>
            </svg>
            Add to cart
          </button>
        </div>

        {{-- Customize CTA --}}
        <button class="btn-outline w-full py-3.5 rounded-xl text-sm font-bold uppercase tracking-wider flex items-center justify-center gap-2 mb-6">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
          Open in Customiser
        </button>

        {{-- Trust badges --}}
        <div class="grid grid-cols-3 gap-3 pt-5 border-t border-gray-100">
          <div class="text-center">
            <div class="text-xl mb-1">🚚</div>
            <p class="text-[11px] font-semibold text-navy">Free shipping</p>
            <p class="text-[10px] text-gray-400">Over $200</p>
          </div>
          <div class="text-center">
            <div class="text-xl mb-1">🔄</div>
            <p class="text-[11px] font-semibold text-navy">30-day returns</p>
            <p class="text-[10px] text-gray-400">No hassle</p>
          </div>
          <div class="text-center">
            <div class="text-xl mb-1">🛡️</div>
            <p class="text-[11px] font-semibold text-navy">2-year warranty</p>
            <p class="text-[10px] text-gray-400">Hand-stitched</p>
          </div>
        </div>

      </div>
    </div>
  </div>

  {{-- ── You may also like ── --}}
  @if($related->count() > 0)
  <div class="mb-16">
    <h2 class="font-display font-extrabold text-2xl text-navy mb-6">You may also like</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
      @foreach($related as $rel)
      <div class="prod-card group relative bg-white rounded-2xl border border-gray-100 overflow-hidden">

        @if($rel->badge)
        <span class="absolute top-2.5 left-2.5 z-10 badge-{{ strtolower($rel->badge) }} text-[9px] font-extrabold px-2 py-0.5 rounded-full uppercase">{{ $rel->badge }}</span>
        @endif

        @if($rel->is_customizable)
        <span class="absolute top-2.5 right-2.5 z-10 tag-customizable text-[9px]">CUSTOMISABLE</span>
        @endif

        <a href="{{ route('products.show', $rel->slug) }}">
          @if($rel->image_url)
            <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}"
                 class="w-full h-[180px] object-contain p-4 bg-[#F8F6F0] hover:scale-105 transition-transform duration-300"
                 loading="lazy"
                 onerror="this.onerror=null;this.src='';this.parentElement.innerHTML='<div class=\'h-[180px] bg-gray-50 flex items-center justify-center text-5xl\'>⚽</div>'"/>
          @else
            <div class="h-[180px] bg-gray-50 flex items-center justify-center text-5xl">⚽</div>
          @endif
        </a>

        <div class="p-3.5">
          <div class="flex items-center gap-1.5 mb-1">
            <span class="tag-customizable text-[9px] font-bold px-1.5 py-0.5 rounded">{{ strtoupper(\App\Models\Product::categories()[$rel->category] ?? $rel->category) }}</span>
            @if($rel->series)
            <span class="text-[10px] text-gray-400">{{ $rel->series }}</span>
            @endif
          </div>
          <a href="{{ route('products.show', $rel->slug) }}" class="font-display font-bold text-navy text-sm hover:text-gold transition-colors line-clamp-1 block mb-2">
            {{ $rel->name }}
          </a>
          <div class="flex items-center justify-between">
            <span class="font-display font-extrabold text-navy">${{ number_format($rel->price,0) }}</span>
            <button onclick="addToCart({{ $rel->id }}, '{{ addslashes($rel->name) }}', '{{ $rel->image_url }}', {{ $rel->price }})"
                    class="w-7 h-7 rounded-full bg-navy hover:bg-gold transition-colors flex items-center justify-center"
                    aria-label="Add to cart">
              <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </button>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
  @endif

</div>

@push('scripts')
<script>
function changeQty(delta) {
  const input = document.getElementById('qty-input');
  const val   = Math.max(1, Math.min(50, parseInt(input.value || 1) + delta));
  input.value = val;
}

function addToCartFromDetail(productId, name, imgUrl, price) {
  const qty = parseInt(document.getElementById('qty-input').value || 1);
  const btn = document.getElementById('add-cart-btn');

  btn.disabled = true;
  btn.innerHTML = `<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Adding...`;

  fetch('{{ route("cart.add") }}', {
    method: 'POST',
    headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, Accept:'application/json' },
    body: JSON.stringify({ product_id: productId, quantity: qty })
  })
  .then(r => r.json())
  .then(d => {
    if (d.success) {
      updateBadge(d.cart_count);
      showToast(`<strong>${name}</strong> added to cart!`, 'success');
      addItemToDrawer(productId, name, imgUrl, price, d.cart_count);
      openCart();
    }
  })
  .finally(() => {
    btn.disabled = false;
    btn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14"/></svg> Add to cart`;
  });
}
</script>
@endpush

@endsection
