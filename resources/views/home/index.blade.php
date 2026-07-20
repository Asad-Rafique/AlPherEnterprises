@extends('layouts.app')

@section('title', 'Prosphere Football — Global Custom Football Manufacturer & Exporter')

@section('content')

{{-- ═══════════════════════════════════════
    HERO SECTION
═══════════════════════════════════════ --}}
<section class="bg-cream min-h-[92vh] flex items-center relative overflow-hidden">

  {{-- Background subtle pattern --}}
  <div class="absolute inset-0 pointer-events-none" style="background-image:radial-gradient(circle at 70% 50%, rgba(201,151,42,.06) 0%, transparent 60%)"></div>

  <div class="max-w-7xl mx-auto px-6 w-full py-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

      {{-- Left: Copy --}}
      <div>
        {{-- Eyebrow --}}
        <div class="inline-flex items-center gap-2.5 border border-gold/30 bg-gold/8 rounded-full px-5 py-2 mb-8">
          <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
          <span class="text-xs font-black text-gold tracking-widest uppercase">Trusted by 2,000+ Brands Worldwide</span>
        </div>

        {{-- Main heading — very large, bold --}}
        <h1 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
  <span class="shine-text">Crafting World-<br/>Class</span><br/>
  <span class="shine-text-black">Custom Footballs</span><br/>
  <span class="shine-text-black">for Global Brands.</span>
</h1>

        <p class="text-navy/55 font-medium leading-relaxed mb-9 max-w-lg"
           style="font-size:17px;">
          Prosphere Football is an international custom football manufacturer
          &amp; exporter — OEM, private label and bulk production for clubs,
          academies and sports brands in 40+ countries.
        </p>

        <div class="flex flex-wrap gap-4">
          <a href="{{ route('designer') }}"
             class="btn-gold inline-flex items-center gap-2 px-7 py-4 rounded-2xl font-display font-black uppercase tracking-wider"
             style="font-size:14px;">
            Design Your Football
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
          </a>
          <button onclick="document.getElementById('quote-modal').classList.remove('hidden')"
                  class="btn-outline-dark inline-flex items-center gap-2 px-7 py-4 rounded-2xl font-display font-black uppercase tracking-wider"
                  style="font-size:14px;">
            Request Wholesale Quote
          </button>
        </div>

        {{-- Trust badges --}}
        <div class="flex flex-wrap items-center gap-6 mt-9 pt-9 border-t border-navy/10">
          @foreach(['FIFA Quality Pro','500K+ Balls Manufactured','40+ Countries'] as $badge)
          <div class="flex items-center gap-2">
            <div class="w-6 h-6 rounded-full bg-gold flex items-center justify-center shrink-0">
              <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
            </div>
            <span class="text-sm text-navy/55 font-semibold">{{ $badge }}</span>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Right: Modern Hero Image Frame --}}
      <div class="flex justify-center lg:justify-end">
        <div class="relative w-full max-w-[560px]">

          {{-- Main modern frame --}}
          <div class="relative rounded-[28px] overflow-hidden shadow-2xl"
               style="background:linear-gradient(145deg,#F0E8D8,#E8DECA);aspect-ratio:4/3.2">

            {{-- Decorative corner accents --}}
            <div class="absolute top-4 left-4 w-16 h-16 border-t-4 border-l-4 border-gold/40 rounded-tl-2xl z-10 pointer-events-none"></div>
            <div class="absolute bottom-4 right-4 w-16 h-16 border-b-4 border-r-4 border-gold/40 rounded-br-2xl z-10 pointer-events-none"></div>

            {{-- Ball image --}}
            <img src="{{ asset('images/b05.jpg') }}"
                 alt="Prosphere Pro Match Ball"
                 class="w-full h-full object-contain p-8 hover:scale-105 transition-transform duration-700"
                 onerror="this.onerror=null;this.src='';this.parentElement.style.display='flex';this.parentElement.style.alignItems='center';this.parentElement.style.justifyContent='center';this.remove();this.parentElement.innerHTML+='<div style=\'font-size:120px\'>⚽</div>'"/>

            {{-- Floating product label --}}
            <div class="absolute bottom-5 left-5 right-5 z-20">
              <div class="bg-white/90 backdrop-blur-md rounded-2xl px-5 py-3.5 flex items-center justify-between shadow-lg border border-white/50">
                <div>
                  <p class="text-[11px] font-black text-gold uppercase tracking-widest mb-0.5">Pro Match Series</p>
                  <p class="font-display font-black text-navy" style="font-size:15px;">Prosphere Pro Match — Gold Edition</p>
                </div>
                <span class="bg-gold text-white text-[10px] font-black px-3 py-1.5 rounded-full uppercase tracking-wide">NEW</span>
              </div>
            </div>
          </div>

          {{-- Floating stat cards --}}
          <div class="absolute -bottom-5 -left-6 bg-navy text-white rounded-2xl px-5 py-3.5 shadow-2xl border border-white/5">
            <span class="text-gold font-display font-black text-2xl">500K+</span>
            <p class="text-white/50 text-xs font-semibold mt-0.5">Balls Produced</p>
          </div>

          <div class="absolute -top-4 -right-4 bg-white rounded-2xl px-4 py-3 shadow-xl border border-gray-100">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 rounded-full bg-gold/15 flex items-center justify-center">
                <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
              </div>
              <div>
                <p class="font-display font-black text-navy text-xs">FIFA Quality Pro</p>
                <p class="text-[10px] text-gray-400 font-medium">Certified</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════
    TRUSTED BY BAR
═══════════════════════════════════════ --}}
<section class="bg-navy/5 border-y border-navy/10 py-5">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex flex-col sm:flex-row items-center gap-6">
      <span class="text-xs text-navy/40 uppercase tracking-widest font-black whitespace-nowrap">Trusted by clubs, academies, distributors & sports brands worldwide</span>
      <div class="flex flex-wrap justify-center gap-6 sm:gap-8">
        @foreach(['FC Atlas','Al-Nasser FC','Dunmore FC Academy','Azkera Sports','Valdagrad Club','Origin Distributors'] as $brand)
        <span class="text-xs font-black text-navy/25 uppercase tracking-widest">{{ $brand }}</span>
        @endforeach
      </div>
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════
    STATS
═══════════════════════════════════════ --}}
<section class="bg-cream py-12">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      @foreach($stats as $stat)
      <div class="stat-card text-center py-8 px-4 rounded-2xl">
        <p class="font-display font-black text-navy leading-none mb-2" style="font-size:clamp(40px,5vw,56px);">{{ $stat['number'] }}</p>
        <p class="text-xs text-navy/40 uppercase tracking-widest font-bold">{{ $stat['label'] }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════
    CATEGORY GRID
═══════════════════════════════════════ --}}
<section class="bg-cream py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex items-end justify-between mb-10">
      <div>
        <p class="text-xs text-gold font-black uppercase tracking-widest mb-2">ALL CATEGORIES</p>
        <h2 class="font-display font-black text-navy leading-tight"
            style="font-size:clamp(36px,5vw,52px);">A football for every level</h2>
      </div>
      <a href="{{ route('gallery') }}" class="text-sm font-black text-navy/50 hover:text-gold transition-colors flex items-center gap-1">
        Explore the shop
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
      </a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
      @foreach($categories as $cat)
      <a href="{{ route('gallery', ['category' => $cat['key']]) }}" class="cat-card p-5 flex items-center gap-4 group">
        <div class="w-12 h-12 rounded-xl bg-gold/10 flex items-center justify-center shrink-0 group-hover:bg-gold transition-colors">
          <span class="text-xl">{{ \App\Models\Product::getCategoryIcon($cat['key']) }}</span>
        </div>
        <div class="flex-1 min-w-0">
          <p class="font-display font-black text-sm text-navy truncate">{{ $cat['label'] }}</p>
          <p class="text-xs text-navy/40 font-medium truncate mt-0.5">{{ $cat['desc'] }}</p>
        </div>
        <svg class="w-5 h-5 text-navy/20 group-hover:text-gold transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
      </a>
      @endforeach
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════
    CUSTOMIZER SECTION — hero.jpg
═══════════════════════════════════════ --}}
<section class="bg-cream py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="customizer-section grid grid-cols-1 lg:grid-cols-2">

      {{-- Left: hero.jpg --}}
      <div class="relative min-h-96 lg:min-h-auto flex items-center justify-center overflow-hidden"
     style="background:linear-gradient(145deg,#F8F4EE,#EDE6D8)">
  <img src="{{ asset('images/b11.jpg') }}"
       alt="Custom Football Designer"
       class="relative z-10 w-full h-full object-cover hover:scale-105 transition-transform duration-500"
       onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex'"/>
  <div class="relative z-10 text-9xl select-none hidden items-center justify-center w-72 h-72">⚽</div>
        <div class="absolute top-5 left-5 z-20">
          <span class="bg-gold text-white text-xs font-black px-4 py-2 rounded-full uppercase tracking-wide shadow-lg">Top 25 Designs</span>
        </div>
        {{-- Decorative dots --}}
        <div class="absolute bottom-0 right-0 w-32 h-32 opacity-5">
          <div class="grid grid-cols-6 gap-2 p-4">
            @for($i=0;$i<36;$i++)<div class="w-1.5 h-1.5 rounded-full bg-white"></div>@endfor
          </div>
        </div>
      </div>

      {{-- Right: Description --}}
      <div class="p-10 lg:p-14 flex flex-col justify-center">
        <p class="text-xs text-gold font-black uppercase tracking-widest mb-3">CUSTOM DESIGNER</p>
        <h2 class="font-display font-black text-navy mb-5 leading-tight"
            style="font-size:clamp(28px,3.5vw,40px);">
          Build the ball<br/>your brand deserves.
        </h2>
        <p class="text-navy/55 text-base font-medium leading-relaxed mb-8">
          Upload your logo, pick colors, choose panels and materials,
          add sponsor placements and player names — see every change in 360°
          before you order a single ball.
        </p>
        <div class="grid grid-cols-2 gap-x-6 gap-y-3 mb-9">
          @foreach(['Upload Logo','Choose Panels','Add Team Name','Select Material','360° Preview','AI Designer'] as $feat)
          <div class="flex items-center gap-2.5">
            <div class="w-5 h-5 rounded-full border-2 border-gold/40 flex items-center justify-center shrink-0">
              <div class="w-2 h-2 rounded-full bg-gold"></div>
            </div>
            <span class="text-sm text-navy/60 font-semibold">{{ $feat }}</span>
          </div>
          @endforeach
        </div>
        <div class="flex flex-wrap gap-3">
          <a href="{{ route('designer') }}" class="btn-gold px-7 py-3.5 rounded-2xl font-display font-black uppercase tracking-wider inline-flex items-center gap-2" style="font-size:13px;">
            Open the Designer
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
          </a>
          <a href="{{ route('gallery') }}" class="btn-outline-dark px-7 py-3.5 rounded-2xl font-display font-black uppercase tracking-wider" style="font-size:13px;">
            See Customer Designs
          </a>
        </div>
      </div>
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════
    MANUFACTURING PROCESS — 7 steps
═══════════════════════════════════════ --}}
<section class="bg-cream-dark py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="mb-12">
      <p class="text-xs text-gold font-black uppercase tracking-widest mb-3">MANUFACTURING PROCESS</p>
      <h2 class="font-display font-black text-navy leading-tight"
          style="font-size:clamp(32px,4vw,48px);">
        Seven steps to a<br/>championship-grade football.
      </h2>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
      @foreach($processSteps as $step)
      <div class="process-step p-6 rounded-2xl">
        <p class="text-xs text-gold font-black tracking-widest mb-3 uppercase">Step {{ $step['step'] }}</p>
        <h3 class="font-display font-black text-navy text-base mb-2">{{ $step['title'] }}</h3>
        <p class="text-xs text-navy/50 leading-relaxed font-medium">{{ $step['desc'] }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════
    MANUFACTURING BASE — factory.jpg
═══════════════════════════════════════ --}}
<section class="bg-cream py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">

      {{-- factory.jpg image --}}
      <div class="relative rounded-3xl overflow-hidden shadow-2xl" style="aspect-ratio:16/10;min-height:320px">
        <img src="{{ asset('images/factory.jpg') }}"
             alt="Prosphere Football Factory Sialkot"
             class="w-full h-full object-cover"
             onerror="this.onerror=null;this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#1A1F2E,#242B3D)';this.parentElement.innerHTML+='<div style=\'width:100%;height:100%;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:12px\'><div style=\'font-size:64px\'>🏭</div><p style=\'color:rgba(255,255,255,.4);font-size:14px\'>Factory — Live Look</p></div>'"/>
        <div class="absolute inset-0 bg-gradient-to-t from-navy/30 to-transparent pointer-events-none"></div>
        <div class="absolute bottom-5 left-5">
          <a href="{{ route('manufacturing') }}" class="bg-white/90 backdrop-blur text-navy text-xs font-black px-4 py-2.5 rounded-full flex items-center gap-2 hover:bg-white transition-colors shadow-lg">
            <svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Inside Prosphere — Live Loop
          </a>
        </div>
      </div>

      <div>
        <p class="text-xs text-gold font-black uppercase tracking-widest mb-4">MANUFACTURING BASE</p>
        <h2 class="font-display font-black text-navy mb-6 leading-tight"
            style="font-size:clamp(28px,3.5vw,42px);">
          Engineered in Sialkot.<br/>Trusted on every continent.
        </h2>
        <p class="text-navy/55 font-medium leading-relaxed mb-7" style="font-size:15px;">
          Our 80,000 sq ft facility combines premium PU leather technology,
          thermal bonding, precision stitching and FIFA-aligned quality control
          across a single integrated line.
        </p>
        <div class="grid grid-cols-2 gap-3 mb-7">
          @foreach(['PU Leather Tech','Thermal Bonding','FIFA Standards','ISO 9001'] as $feat)
          <div class="cert-card flex items-center gap-3 px-4 py-3.5 rounded-xl">
            <div class="w-7 h-7 bg-gold/15 rounded-full flex items-center justify-center shrink-0">
              <svg class="w-3.5 h-3.5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
            </div>
            <span class="text-sm font-black text-navy">{{ $feat }}</span>
          </div>
          @endforeach
        </div>
        <a href="{{ route('manufacturing') }}" class="btn-outline-dark inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl font-display font-black" style="font-size:13px;">
          Tour our factory →
        </a>
      </div>
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════
    GLOBAL EXPORT — Real Map with highlighted countries
═══════════════════════════════════════ --}}
<section class="bg-cream-dark py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="mb-10">
      <p class="text-xs text-gold font-black uppercase tracking-widest mb-3">GLOBAL EXPORT</p>
      <h2 class="font-display font-black text-navy leading-tight mb-3 shine-gold"
    style="font-size:clamp(32px,4vw,48px);">
  Shipping to 40+ countries.<br/>Built for global brands.
</h2>
      <p class="text-navy/50 font-medium max-w-xl" style="font-size:15px;">
        From boutique clubs in Europe to national academies across the Gulf —
        we handle export documents, customs and last-mile delivery end-to-end.
      </p>
    </div>

    {{-- Real OpenStreetMap embed (no API key needed) --}}
    <div class="rounded-3xl overflow-hidden shadow-2xl mb-8 border-4 border-white/50"
         style="height:400px;position:relative">

      {{-- Real Map via OpenStreetMap --}}
      <iframe
        src="https://www.openstreetmap.org/export/embed.html?bbox=-180,-60,180,75&amp;layer=mapnik&amp;marker=32.4945,74.5229"
        style="width:100%;height:100%;border:none;display:block"
        title="Prosphere Football - Global Export Locations"
        loading="lazy">
      </iframe>

      {{-- Overlay: shipping countries highlighted as pins --}}
      <div class="absolute inset-0 pointer-events-none" style="background:linear-gradient(to bottom, transparent 60%, rgba(235,227,213,.4))"></div>
@php
$mapPins = [
  ['name'=>'United States','x'=>22.6,'y'=>26.1],
  ['name'=>'United Kingdom','x'=>49.4,'y'=>15.6],
  ['name'=>'Germany','x'=>52.8,'y'=>17.8],
  ['name'=>'France','x'=>50.6,'y'=>21.0],
  ['name'=>'Australia','x'=>86.9,'y'=>74.1],
  ['name'=>'UAE','x'=>65.0,'y'=>37.8],
  ['name'=>'Saudi Arabia','x'=>62.5,'y'=>37.8],
  ['name'=>'Japan','x'=>88.3,'y'=>28.9],
  ['name'=>'Netherlands','x'=>51.6,'y'=>16.8],
  ['name'=>'Spain','x'=>48.9,'y'=>25.9],
  ['name'=>'Italy','x'=>53.5,'y'=>23.9],
  ['name'=>'Brazil','x'=>34.7,'y'=>63.0],
  ['name'=>'Canada','x'=>20.6,'y'=>14.1],
  ['name'=>'Poland','x'=>55.3,'y'=>17.0],
  ['name'=>'Belgium','x'=>51.3,'y'=>17.9],
  ['name'=>'Malaysia','x'=>78.3,'y'=>52.6],
];
@endphp
@foreach($mapPins as $pin)
<div class="absolute z-30" style="left:{{ $pin['x'] }}%;top:{{ $pin['y'] }}%;transform:translate(-50%,-50%)">
  <div class="group/pin relative">
    <div class="w-3 h-3 rounded-full bg-gold border-2 border-white shadow-lg cursor-pointer hover:scale-150 transition-transform"></div>
    <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 bg-navy text-white text-[10px] font-black px-2.5 py-1 rounded-md opacity-0 group-hover/pin:opacity-100 transition-opacity whitespace-nowrap pointer-events-none shadow-lg">
      {{ $pin['name'] }}
    </span>
  </div>
</div>
@endforeach
      {{-- Factory location badge --}}
      <div class="absolute top-4 left-4 bg-white/95 backdrop-blur rounded-xl px-4 py-2.5 shadow-lg flex items-center gap-2 border border-gold/20">
        <div class="w-3 h-3 rounded-full bg-gold animate-pulse"></div>
        <span class="font-display font-black text-navy text-xs">Sialkot Factory, Pakistan</span>
      </div>

      {{-- Shipping count --}}
      <div class="absolute top-4 right-4 bg-navy/90 backdrop-blur rounded-xl px-4 py-2.5 shadow-lg border border-white/10">
        <p class="font-display font-black text-gold text-lg leading-none">40+</p>
        <p class="text-white/50 text-[10px] font-semibold">Countries Served</p>
      </div>
    </div>

    {{-- Highlighted shipping countries --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2">
      @foreach([
        ['🇺🇸','United States'],['🇬🇧','United Kingdom'],['🇩🇪','Germany'],
        ['🇫🇷','France'],['🇦🇺','Australia'],['🇦🇪','UAE'],
        ['🇸🇦','Saudi Arabia'],['🇯🇵','Japan'],['🇳🇱','Netherlands'],
        ['🇪🇸','Spain'],['🇮🇹','Italy'],['🇧🇷','Brazil'],
        ['🇨🇦','Canada'],['🇵🇱','Poland'],['🇧🇪','Belgium'],
        ['🇲🇾','Malaysia'],
      ] as [$flag,$name])
      <div class="bg-white rounded-xl px-3 py-2.5 flex items-center gap-2 border border-navy/6 hover:border-gold/40 hover:shadow-md transition-all">
        <span class="text-base">{{ $flag }}</span>
        <span class="text-xs font-bold text-navy/60 truncate">{{ $name }}</span>
      </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════
    INDUSTRY SOLUTIONS
═══════════════════════════════════════ --}}
<section class="bg-cream py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="mb-10">
      <p class="text-xs text-gold font-black uppercase tracking-widest mb-3">INDUSTRY SOLUTIONS</p>
      <h2 class="font-display font-black text-navy leading-tight"
          style="font-size:clamp(32px,4vw,48px);">Built for every kind of buyer.</h2>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
      @foreach($industrySolutions as $sol)
      <a href="{{ route('industries') }}" class="cat-card p-6 text-center group">
        <div class="w-12 h-12 rounded-2xl bg-gold/10 flex items-center justify-center mx-auto mb-4 group-hover:bg-gold transition-colors">
          <span class="text-xl">{{ ['clubs'=>'🏆','academies'=>'🎓','brands'=>'🏷️','retailers'=>'🛒','events'=>'🎉'][$sol['key']] ?? '⚽' }}</span>
        </div>
        <h3 class="font-display font-black text-sm text-navy mb-1.5">{{ $sol['label'] }}</h3>
        <p class="text-xs text-navy/40 font-medium leading-relaxed">{{ $sol['desc'] }}</p>
      </a>
      @endforeach
    </div>
    <a href="{{ route('industries') }}" class="text-sm font-black text-navy/40 hover:text-gold transition-colors flex items-center gap-1 w-fit">
      20+ solutions →
    </a>
  </div>
</section>


{{-- ═══════════════════════════════════════
    INNOVATION LAB
═══════════════════════════════════════ --}}
<section class="bg-cream-dark py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="mb-10">
      <p class="text-xs text-gold font-black uppercase tracking-widest mb-3">INNOVATION LAB</p>
      <h2 class="font-display font-black text-navy leading-tight mb-3"
          style="font-size:clamp(32px,4vw,48px);">
        Engineering the future of football.
      </h2>
      <p class="text-navy/50 font-medium max-w-xl" style="font-size:15px;">
        Material science, aerodynamics and AI-assisted panel design — developed in-house.
      </p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      @foreach($innovations as $innov)
      <div class="innov-card p-7 rounded-2xl group">
        <div class="w-12 h-12 bg-gold/20 rounded-2xl flex items-center justify-center mb-5 group-hover:bg-gold transition-colors">
          <span class="text-2xl">{{ $innov['icon'] }}</span>
        </div>
        <h3 class="font-display font-black text-navy text-base mb-2.5">{{ $innov['title'] }}</h3>
<p class="text-navy/50 text-sm font-medium leading-relaxed mb-4">{{ $innov['desc'] }}</p>
        <a href="{{ route('innovation') }}" class="text-gold text-xs font-black tracking-widest uppercase hover:text-gold/70 transition-colors">{{ $innov['link'] }}</a>
      </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════
    SIGNATURE FOOTBALLS — 10 products (b01-b10)
═══════════════════════════════════════ --}}
<section class="bg-cream py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex items-end justify-between mb-10">
      <div>
        <p class="text-xs text-gold font-black uppercase tracking-widest mb-2">FEATURED</p>
        <h2 class="font-display font-black text-navy leading-tight"
            style="font-size:clamp(32px,4vw,48px);">Signature footballs</h2>
      </div>
      <a href="{{ route('gallery') }}" class="text-sm font-black text-navy/40 hover:text-gold transition-colors flex items-center gap-1">
        View all 169 designs
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
      </a>
    </div>

    {{-- 10 products grid using b01.jpg to b10.jpg --}}
    @php
    $signatureProducts = [
      ['img'=>'b01.jpg','name'=>'Pro Match A1',        'cat'=>'MATCH',    'price'=>69, 'badge'=>'HOT',  'bc'=>'hot'],
      ['img'=>'b02.jpg','name'=>'Stadium Elite B2',    'cat'=>'MATCH',    'price'=>73, 'badge'=>'',     'bc'=>'new'],
      ['img'=>'b03.jpg','name'=>'Tournament Pro C3',   'cat'=>'MATCH',    'price'=>77, 'badge'=>'',     'bc'=>'new'],
      ['img'=>'b12.jpg','name'=>'Champion League D4',  'cat'=>'MATCH',    'price'=>82, 'badge'=>'SALE', 'bc'=>'sale'],
      ['img'=>'b15.jpg','name'=>'Velocity X E5',       'cat'=>'TRAINING', 'price'=>86, 'badge'=>'',     'bc'=>'new'],
      ['img'=>'hero.jpg','name'=>'Pro Match F6',        'cat'=>'TRAINING', 'price'=>90, 'badge'=>'',     'bc'=>'new'],
      ['img'=>'b05.jpg','name'=>'Stadium Elite G7',    'cat'=>'MATCH',    'price'=>94, 'badge'=>'NEW',  'bc'=>'new'],
      ['img'=>'b16.jpg','name'=>'Tournament Pro H8',   'cat'=>'MATCH',    'price'=>58, 'badge'=>'',     'bc'=>'new'],
      ['img'=>'b14.jpg','name'=>'Champion League I9',  'cat'=>'PREMIUM',  'price'=>103,'badge'=>'',     'bc'=>'hot'],
      ['img'=>'b11.jpg','name'=>'Velocity X J10',      'cat'=>'MATCH',    'price'=>107,'badge'=>'NEW',  'bc'=>'new'],
    ];
    @endphp

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-5 mb-8">
      @foreach($signatureProducts as $p)
      <a href="{{ route('gallery') }}" class="prod-card group">
        {{-- Badge --}}
        @if($p['badge'])
        <div class="relative">
          <span class="absolute top-3 left-3 z-10 badge-{{ $p['bc'] }} text-xs font-black px-2.5 py-1 rounded-full uppercase tracking-wide">{{ $p['badge'] }}</span>
        </div>
        @endif

        {{-- Image --}}
        <img src="{{ asset('images/' . $p['img']) }}"
             alt="{{ $p['name'] }}"
             loading="lazy"
             onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex'"
             class="group-hover:scale-105 transition-transform duration-300"/>
        <div class="w-full h-[210px] bg-gradient-to-br from-navy/5 to-gold/5 items-center justify-center hidden">
          <span class="text-5xl">⚽</span>
        </div>

        <div class="p-4">
          <p class="text-xs text-navy/40 uppercase tracking-wider mb-1 font-bold">{{ $p['cat'] }}</p>
          <h3 class="font-display font-black text-navy text-sm mb-3 line-clamp-2">{{ $p['name'] }}</h3>
          <div class="flex items-center justify-between">
            <span class="font-display font-black text-navy text-lg">${{ $p['price'] }}</span>
            <button class="w-8 h-8 rounded-full bg-gold/10 hover:bg-gold flex items-center justify-center group/btn transition-colors" aria-label="Add to cart">
              <svg class="w-4 h-4 text-gold group-hover/btn:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            </button>
          </div>
        </div>
      </a>
      @endforeach
    </div>

    {{-- Category filter pills --}}
    <div class="flex flex-wrap gap-2">
      @foreach(['Match Footballs','Training Footballs','Club Footballs','Academy Footballs','Premium Collection'] as $pill)
      <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border-2 border-navy/8 bg-white hover:border-gold hover:text-gold text-xs text-navy/50 font-black transition-colors">
        {{ $pill }} →
      </a>
      @endforeach
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════
    CERTIFICATIONS
═══════════════════════════════════════ --}}
<section class="bg-cream-dark py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">
      <div>
        <p class="text-xs text-gold font-black uppercase tracking-widest mb-4">CERTIFICATION STANDARDS</p>
        <h2 class="font-display font-black text-navy mb-5 leading-tight"
            style="font-size:clamp(28px,3.5vw,42px);">Independently verified quality.</h2>
        <p class="text-navy/55 font-medium leading-relaxed mb-7" style="font-size:15px;">
          Every ball backed by FIFA Quality Pro testing, ISO 9001 management,
          BSCI ethical production and full REACH compliance — with complete export
          documentation included.
        </p>
        <a href="{{ route('certifications') }}" class="btn-outline-dark inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl font-display font-black" style="font-size:13px;">
          See all certifications →
        </a>
      </div>
      <div class="grid grid-cols-2 gap-4">
        @foreach($certifications as $cert)
        <div class="cert-card p-6 rounded-2xl">
          <div class="w-10 h-10 rounded-xl bg-gold/15 flex items-center justify-center mb-4">
            <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
          </div>
          <h3 class="font-display font-black text-navy text-sm mb-1.5">{{ $cert['title'] }}</h3>
          <p class="text-xs text-navy/40 font-medium leading-relaxed">{{ $cert['desc'] }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════
    TESTIMONIALS
═══════════════════════════════════════ --}}
<section class="bg-cream py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="mb-10">
      <p class="text-xs text-gold font-black uppercase tracking-widest mb-3">TESTIMONIALS</p>
      <h2 class="font-display font-black text-navy leading-tight"
          style="font-size:clamp(32px,4vw,48px);">What our global partners say.</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
      @foreach([
        ['name'=>'Marcus Brent',  'role'=>'Director',           'company'=>'Atlas United (Germany)', 'text'=>'Prosphere Football replaced our previous supplier across two seasons. Print quality, consistency and durability are genuinely on par with the big names at 60% of the cost.','stars'=>4],
        ['name'=>'Aisha Khan',    'role'=>'Head Coach',          'company'=>'Blue Rock Academy (UAE)', 'text'=>'I ordered 32-panel academy balls in three colorways. From design proof to delivery in 18 days. Their account team is exceptional.','stars'=>5],
        ['name'=>'Luca Romero',   'role'=>'Founder',             'company'=>'Arena Sports (Italy)',   'text'=>'We private-labeled it as our own ball through Prosphere Football partnership — they treat our brand like their own.','stars'=>5],
      ] as $t)
      <div class="test-card p-7 rounded-2xl">
        <div class="flex items-center gap-1 mb-5">
  @for($i=1;$i<=5;$i++)<svg class="w-3.5 h-3.5 {{ $i<=$t['stars'] ? 'star' : 'text-navy/10' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
</div>
         <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0
        <p class="text-sm text-navy/65 leading-relaxed mb-6 font-medium">"{{ $t['text'] }}"</p>
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-gold/15 flex items-center justify-center shrink-0">
            <span class="text-sm font-black text-gold">{{ strtoupper(substr($t['name'],0,1)) }}</span>
          </div>
          <div>
            <p class="text-sm font-black text-navy">{{ $t['name'] }}</p>
            <p class="text-xs text-navy/40 font-medium">{{ $t['role'] }} — {{ $t['company'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ═══════════════════════════════════════
    FINAL CTA
═══════════════════════════════════════ --}}
<section class="bg-cream-dark py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="cta-final p-12 lg:p-16 relative overflow-hidden">
      <div class="absolute top-0 right-0 w-72 h-72 bg-gold/5 rounded-full -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
      <div class="absolute bottom-0 left-0 w-48 h-48 bg-navy/3 rounded-full translate-y-1/2 -translate-x-1/2 pointer-events-none"></div>
      <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div>
          <div class="flex flex-wrap gap-2 mb-6">
            @foreach(['FOR CLUBS','ACADEMIES','DISTRIBUTORS','BRANDS'] as $tag)
            <span class="text-xs font-black text-gold/70 border-2 border-gold/25 rounded-full px-3 py-1 uppercase tracking-wider">{{ $tag }}</span>
            @endforeach
          </div>
          <h2 class="font-display font-black text-navy mb-5 leading-tight"
              style="font-size:clamp(28px,4vw,44px);">
            Ready to craft<br/>your signature ball?
          </h2>
          <p class="text-navy/50 font-medium leading-relaxed" style="font-size:15px;">
            Tell us your specs, branding and quantities. You'll have a free
            digital design proof and wholesale quote within 24 hours.
          </p>
          <a href="{{ route('contact') }}" class="text-sm font-black text-gold hover:text-gold/70 transition-colors flex items-center gap-1 mt-5">
            Or talk to sales team →
          </a>
        </div>
        <div class="flex flex-col sm:flex-row gap-4">
          <button onclick="document.getElementById('quote-modal').classList.remove('hidden')"
                  class="btn-gold flex-1 flex items-center justify-center gap-2 px-6 py-5 rounded-2xl font-display font-black uppercase tracking-wider shadow-lg"
                  style="font-size:13px;">
            Request Wholesale Quote
          </button>
          <a href="{{ route('designer') }}"
             class="btn-outline-dark flex-1 flex items-center justify-center gap-2 px-6 py-5 rounded-2xl font-display font-black uppercase tracking-wider"
             style="font-size:13px;">
            Open Custom Designer
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
