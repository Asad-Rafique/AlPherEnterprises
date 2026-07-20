@extends('layouts.app')
@section('title', 'Checkout — Prosphere Football')
@section('content')

<main class="max-w-6xl mx-auto px-5 py-12">
  <h1 class="font-display font-black text-navy text-4xl mb-8">Checkout</h1>

  <form id="checkout-form" class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    @csrf
    <div class="lg:col-span-2 space-y-6">

      {{-- Contact --}}
      <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h2 class="font-display font-black text-navy text-lg mb-5">Contact</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Email</label>
            <input type="email" name="email" required class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium" placeholder="you@example.com"/>
          </div>
          <div>
            <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Phone</label>
            <input type="text" name="phone" class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium" placeholder="+1 (555) 123-4567"/>
          </div>
        </div>
      </div>

      {{-- Shipping --}}
      <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h2 class="font-display font-black text-navy text-lg mb-5">Shipping address</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">First name</label>
            <input type="text" name="first_name" required class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium"/>
          </div>
          <div>
            <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Last name</label>
            <input type="text" name="last_name" required class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium"/>
          </div>
        </div>
        <div class="mb-4">
          <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Address</label>
          <input type="text" name="address" required class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium" placeholder="123 Athlete St"/>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">City</label>
            <input type="text" name="city" required class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium"/>
          </div>
          <div>
            <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">State</label>
            <input type="text" name="state" class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium"/>
          </div>
          <div>
            <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Zip</label>
            <input type="text" name="zip" class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium"/>
          </div>
        </div>
      </div>

      {{-- Payment --}}
      <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h2 class="font-display font-black text-navy text-lg mb-5">Payment</h2>
        <div class="mb-4">
          <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Card number</label>
          <input type="text" class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium" placeholder="4242 4242 4242 4242"/>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-4">
          <div>
            <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Expiry</label>
            <input type="text" class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium" placeholder="MM/YY"/>
          </div>
          <div>
            <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">CVC</label>
            <input type="text" class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium" placeholder="123"/>
          </div>
        </div>
        <p class="text-xs text-gray-400 flex items-center gap-1.5">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
          Demo checkout — no real charge.
        </p>
      </div>
    </div>

    {{-- Order Summary --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-24">
      <h2 class="font-display font-black text-navy text-lg mb-5">Order</h2>
      <div class="space-y-3 mb-5 pb-5 border-b border-gray-100">
        @foreach($items as $item)
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-lg bg-cream-dark flex items-center justify-center overflow-hidden shrink-0">
            <img src="{{ asset($item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-contain p-1"/>
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-navy truncate">{{ $item->product->name }}</p>
          </div>
          <span class="text-sm font-black text-navy">${{ number_format($item->unit_price * $item->quantity, 2) }}</span>
        </div>
        @endforeach
      </div>
      <div class="flex justify-between text-sm mb-2">
        <span class="text-gray-500">Subtotal</span>
        <span class="font-bold text-navy">${{ number_format($subtotal, 2) }}</span>
      </div>
      <div class="flex justify-between text-sm mb-4">
        <span class="text-gray-500">Shipping</span>
        <span class="font-bold text-green-600">Free</span>
      </div>
      <div class="flex justify-between mb-6">
        <span class="font-display font-black text-navy text-base">Total</span>
        <span class="font-display font-black text-gold text-xl">${{ number_format($subtotal, 2) }}</span>
      </div>
      <button type="submit" id="place-order-btn" class="btn-gold w-full py-3.5 rounded-xl text-sm font-display font-black uppercase tracking-wider flex items-center justify-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        Place order
      </button>
    </div>
  </form>
</main>

<script>
const CSRF = document.querySelector('meta[name=csrf-token]')?.content || '';
document.getElementById('checkout-form').addEventListener('submit', async function(e){
  e.preventDefault();
  const btn = document.getElementById('place-order-btn');
  btn.disabled = true;
  btn.textContent = 'Placing order...';

  const formData = new FormData(this);
  const data = Object.fromEntries(formData.entries());

  try {
    const r = await fetch('{{ route("gallery.checkout.store") }}', {
      method: 'POST',
      headers: {'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
      body: JSON.stringify(data)
    });
    const d = await r.json();
    if (d.success) {
      window.location.href = d.redirect;
    } else {
      alert(d.message || 'Something went wrong.');
      btn.disabled = false;
      btn.innerHTML = 'Place order';
    }
  } catch(err) {
    alert('Error placing order.');
    btn.disabled = false;
    btn.innerHTML = 'Place order';
  }
});
</script>
@endsection