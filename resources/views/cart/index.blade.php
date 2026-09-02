@extends('layouts.app')
@section('title','Your Cart — legacy leathers')
@section('content')
<div class="max-w-5xl mx-auto px-5 py-10">
  <h1 class="font-display font-extrabold text-3xl text-navy mb-8">Your Cart</h1>

  @if($items->count() > 0)
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    {{-- Items --}}
    <div class="lg:col-span-2 space-y-4">
      @foreach($items as $item)
      <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-5" id="cart-row-{{ $item->id }}">
        <div class="w-20 h-20 bg-[#F8F6F0] rounded-xl overflow-hidden shrink-0 flex items-center justify-center">
          @if($item->product->image_url)
            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-contain p-2"/>
          @else
            <span class="text-3xl">⚽</span>
          @endif
        </div>
        <div class="flex-1 min-w-0">
          <a href="{{ route('products.show', $item->product->slug) }}" class="font-display font-bold text-navy hover:text-gold transition-colors">{{ $item->product->name }}</a>
          <p class="text-xs text-gray-400 mt-0.5">Size {{ $item->size }} · {{ $item->product->material }}</p>
          <p class="font-bold text-navy mt-2">${{ number_format($item->unit_price, 2) }}</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden">
            <button onclick="updateQty({{ $item->id }}, {{ $item->quantity - 1 }})" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:bg-gray-50">−</button>
            <span id="qty-{{ $item->id }}" class="w-8 text-center text-sm font-semibold">{{ $item->quantity }}</span>
            <button onclick="updateQty({{ $item->id }}, {{ $item->quantity + 1 }})" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:bg-gray-50">+</button>
          </div>
          <button onclick="removeItem({{ $item->id }})" class="w-8 h-8 rounded-lg hover:bg-red-50 flex items-center justify-center text-gray-300 hover:text-red-400 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
          </button>
        </div>
      </div>
      @endforeach
    </div>

    {{-- Summary --}}
    <div class="lg:col-span-1">
      <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-20">
        <h2 class="font-display font-bold text-navy text-lg mb-5">Order Summary</h2>
        <div class="space-y-3 text-sm mb-5">
          <div class="flex justify-between text-gray-500"><span>Subtotal</span><span id="page-subtotal">${{ number_format($subtotal, 2) }}</span></div>
          <div class="flex justify-between text-gray-500"><span>Shipping</span>
            <span id="page-shipping" class="{{ $shipping === 0 ? 'text-green-600' : '' }}">{{ $shipping === 0 ? 'Free' : '$'.number_format($shipping, 2) }}</span>
          </div>
          <div class="flex justify-between font-display font-extrabold text-navy text-base pt-3 border-t border-gray-100">
            <span>Total</span><span id="page-total">${{ number_format($total, 2) }}</span>
          </div>
        </div>
        <button class="btn-gold w-full py-3.5 rounded-xl text-sm font-bold uppercase tracking-wider mb-3">Proceed to Checkout</button>
        <a href="{{ route('shop') }}" class="btn-outline w-full py-3 rounded-xl text-sm font-bold uppercase tracking-wider block text-center">Continue Shopping</a>
        @if($shipping > 0)
        <p class="text-xs text-center text-gray-400 mt-3">Add ${{ number_format(200-$subtotal, 2) }} more for free shipping</p>
        @else
        <p class="text-xs text-center text-green-500 mt-3">✓ You qualify for free shipping!</p>
        @endif
      </div>
    </div>
  </div>
  @else
  <div class="text-center py-24 bg-white rounded-2xl border border-gray-100">
    <div class="text-7xl mb-5">🛒</div>
    <h2 class="font-display font-bold text-navy text-2xl mb-2">Your cart is empty</h2>
    <p class="text-gray-400 mb-8">Time to add some footballs!</p>
    <a href="{{ route('shop') }}" class="btn-dark px-8 py-3.5 rounded-xl text-sm uppercase tracking-wider inline-block">Shop Now</a>
  </div>
  @endif
</div>

@push('scripts')
<script>
const CSRF2 = document.querySelector('meta[name=csrf-token]').content;

async function updateQty(itemId, newQty) {
  const r = await fetch(`/cart/${itemId}/update`, {
    method: 'PATCH',
    headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF2, Accept:'application/json' },
    body: JSON.stringify({ quantity: newQty })
  });
  const d = await r.json();
  if (d.success) {
    if (d.removed) {
      document.getElementById(`cart-row-${itemId}`)?.remove();
    } else {
      document.getElementById(`qty-${itemId}`).textContent = newQty;
    }
    document.getElementById('page-subtotal').textContent = '$' + d.subtotal;
    document.getElementById('page-shipping').textContent = d.shipping === '0.00' ? 'Free' : '$' + d.shipping;
    document.getElementById('page-total').textContent = '$' + d.total;
    updateBadge(d.cart_count);
    if (d.cart_count === 0) location.reload();
  }
}

async function removeItem(itemId) {
  const r = await fetch(`/cart/${itemId}/remove`, {
    method: 'DELETE',
    headers: { 'X-CSRF-TOKEN': CSRF2, Accept:'application/json' }
  });
  const d = await r.json();
  if (d.success) {
    document.getElementById(`cart-row-${itemId}`)?.remove();
    updateBadge(d.cart_count);
    if (d.cart_count === 0) location.reload();
  }
}
</script>
@endpush
@endsection
