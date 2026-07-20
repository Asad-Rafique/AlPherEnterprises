@extends('layouts.app')
@section('title', 'Your Cart — Prosphere Football')
@section('content')

<main class="max-w-6xl mx-auto px-5 py-12">
  <h1 class="font-display font-black text-navy text-4xl mb-1">Your cart</h1>
  <p class="text-gray-400 text-sm mb-8">{{ $items->sum('quantity') }} items</p>

  @if($items->isEmpty())
  <div class="text-center py-24 bg-white rounded-2xl border border-gray-100">
    <div class="text-6xl mb-4">⚽</div>
    <p class="text-gray-400 mb-4">Your cart is empty.</p>
    <a href="{{ route('gallery') }}" class="btn-gold inline-flex px-6 py-3 rounded-xl text-sm font-black uppercase tracking-wider">Browse Gallery</a>
  </div>
  @else
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

    {{-- LEFT: Items --}}
    <div class="lg:col-span-2 space-y-4">
      @foreach($items as $item)
      <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-5" id="cart-item-{{ $item->id }}">
        <div class="w-20 h-20 rounded-xl bg-cream-dark flex items-center justify-center overflow-hidden shrink-0">
          <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-contain p-1.5"/>
        </div>
        <div class="flex-1 min-w-0">
          <p class="font-display font-black text-navy text-base">{{ $item->product->name }}</p>
          <p class="text-xs text-gold font-bold uppercase tracking-wider mt-0.5">{{ \App\Models\GalleryProduct::categoryLabel($item->product->category) }}</p>
          <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden w-fit mt-3">
            <button onclick="changeQty({{ $item->id }},-1)" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:bg-gray-50 font-light">−</button>
            <span class="w-8 text-center text-sm font-bold text-navy" id="qty-{{ $item->id }}">{{ $item->quantity }}</span>
            <button onclick="changeQty({{ $item->id }},1)" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:bg-gray-50 font-light">+</button>
          </div>
        </div>
        <div class="text-right shrink-0">
          <p class="font-display font-black text-navy text-lg" id="line-total-{{ $item->id }}">${{ number_format($item->unit_price * $item->quantity, 2) }}</p>
          <button onclick="removeItem({{ $item->id }})" class="text-xs text-gray-400 hover:text-red-500 mt-2 flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            Remove
          </button>
        </div>
      </div>
      @endforeach
    </div>

    {{-- RIGHT: Order Summary --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-24">
      <h2 class="font-display font-black text-navy text-lg mb-5">Order summary</h2>
      <div class="flex justify-between text-sm mb-3">
        <span class="text-gray-500">Subtotal</span>
        <span class="font-bold text-navy" id="cart-subtotal">${{ number_format($subtotal, 2) }}</span>
      </div>
      <div class="flex justify-between text-sm mb-4 pb-4 border-b border-gray-100">
        <span class="text-gray-500">Shipping</span>
        <span class="font-bold text-green-600">Free</span>
      </div>
      <div class="flex justify-between mb-6">
        <span class="font-display font-black text-navy">Total</span>
        <span class="font-display font-black text-gold text-xl" id="cart-total">${{ number_format($subtotal, 2) }}</span>
      </div>
      <a href="{{ route('gallery.checkout.index') }}" class="btn-gold w-full py-3.5 rounded-xl text-sm font-display font-black uppercase tracking-wider flex items-center justify-center gap-2">
  Checkout →
</a>
      <a href="{{ route('gallery') }}" class="block text-center text-xs text-gray-400 hover:text-gold mt-4 font-medium">Continue shopping</a>
    </div>
  </div>
  @endif
</main>

<script>
const CSRF = document.querySelector('meta[name=csrf-token]')?.content || '';

async function changeQty(id, delta) {
  const qtyEl = document.getElementById('qty-' + id);
  let qty = Math.max(1, parseInt(qtyEl.textContent) + delta);
  const r = await fetch(`/gallery/cart/${id}`, {
    method: 'PATCH',
    headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
    body: JSON.stringify({quantity: qty})
  });
  const d = await r.json();
  if (d.success) { location.reload(); }
}

async function removeItem(id) {
  const r = await fetch(`/gallery/cart/${id}`, {
    method: 'DELETE',
    headers: {'X-CSRF-TOKEN':CSRF, 'Accept':'application/json'}
  });
  const d = await r.json();
  if (d.success) { document.getElementById('cart-item-'+id).remove(); location.reload(); }
}
</script>
@endsection