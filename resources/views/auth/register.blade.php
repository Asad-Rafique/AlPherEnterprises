@extends('layouts.app')
@section('title', 'Sign Up — Prosphere Football')
@section('content')

<main class="max-w-md mx-auto px-5 py-16">
  <div class="text-center mb-8">
    <h1 class="font-display font-black text-navy text-3xl mb-2">Create your account</h1>
    <p class="text-gray-400 text-sm">Join Prosphere Football to track orders and save designs.</p>
  </div>

  <div class="bg-white rounded-2xl border border-gray-100 p-8">
    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-4 mb-5 text-sm font-medium">
      <ul class="list-disc pl-4 space-y-1">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Full Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required autofocus
               class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium"/>
      </div>
      <div>
        <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required
               class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium"/>
      </div>
      <div>
        <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Password</label>
        <input type="password" name="password" required
               class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium"/>
      </div>
      <div>
        <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Confirm Password</label>
        <input type="password" name="password_confirmation" required
               class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-medium"/>
      </div>
      <button type="submit" class="btn-gold w-full py-3.5 rounded-xl text-sm font-display font-black uppercase tracking-wider">
        Create Account
      </button>
    </form>

    <p class="text-center text-sm text-gray-400 mt-6">
      Already have an account?
      <a href="{{ route('login') }}" class="text-gold font-bold hover:text-gold/70">Log in</a>
    </p>
  </div>
</main>
@endsection