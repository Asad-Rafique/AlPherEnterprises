@extends('layouts.app')
@section('title', 'Order Confirmed — Prosphere Football')
@section('content')
<main class="max-w-2xl mx-auto px-5 py-24 text-center">
  <div class="w-16 h-16 rounded-full bg-green-50 flex items-center justify-center mx-auto mb-6">
    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
  </div>
  <h1 class="font-display font-black text-navy text-3xl mb-3">Order confirmed!</h1>
  <p class="text-gray-500 mb-1">Order number: <span class="font-bold text-navy">{{ $order->order_number }}</span></p>
  <p class="text-gray-400 text-sm mb-8">A confirmation has been sent to {{ $order->email }}</p>
  <a href="{{ route('gallery') }}" class="btn-gold inline-flex px-7 py-3.5 rounded-xl text-sm font-display font-black uppercase tracking-wider">Continue shopping</a>
</main>
@endsection