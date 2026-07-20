@extends('layouts.app')
@section('title', 'Coming Soon — Prosphere Football')
@section('content')
<div class="bg-cream min-h-[60vh] flex items-center justify-center">
  <div class="text-center">
    <div class="text-8xl mb-6">⚽</div>
    <h1 class="font-display font-extrabold text-3xl text-navy mb-3">This page is coming soon</h1>
    <p class="text-navy/50 mb-8">We're building something great. Check back soon.</p>
    <a href="{{ route('home') }}" class="btn-gold px-6 py-3 rounded-xl text-sm uppercase tracking-widest">← Back to Home</a>
  </div>
</div>
@endsection
