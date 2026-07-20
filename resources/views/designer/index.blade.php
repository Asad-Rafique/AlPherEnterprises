@extends('layouts.app')
@section('title', 'Football Customizer — Prosphere Football')
@section('content')

<main class="max-w-7xl mx-auto px-5 py-10">

  {{-- Header --}}
  <div class="flex items-start justify-between flex-wrap gap-4 mb-8">
    <div>
      <p class="text-xs font-black text-gold uppercase tracking-widest mb-2">Live Designer</p>
      <h1 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">Football Customizer</h1>
      <p class="text-gray-400 text-sm max-w-xl">Pick a base, swap colors, choose a pattern, drop your logo and player name. Everything updates in real time.</p>
    </div>
    <button onclick="resetDesigner()" class="btn-outline-dark inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-display font-black">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
      Reset
    </button>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">

    {{-- LEFT: 3D Preview --}}
<div class="lg:sticky lg:top-24 self-start">
  <div class="rounded-3xl overflow-hidden relative shine-frame" style="background:linear-gradient(145deg,#F8F4EE,#EDE6D8);min-height:520px;display:flex;align-items:center;justify-content:center">

    {{-- Ambient shine glow --}}
    <div class="absolute inset-0 pointer-events-none shine-glow"></div>

    {{-- Stage --}}
    <div class="stage" id="stage" style="position:relative;z-index:10">
      <div class="ball-designer" id="ballDesigner">
        <svg viewBox="0 0 200 200" width="380" height="380" class="ball-svg">
          <defs>
            <radialGradient id="ballShade" cx="35%" cy="30%" r="75%">
              <stop offset="0%" stop-color="#fff" stop-opacity=".45"/>
              <stop offset="55%" stop-color="#fff" stop-opacity="0"/>
              <stop offset="100%" stop-color="#000" stop-opacity=".22"/>
            </radialGradient>
          </defs>

          {{-- Base ball --}}
          <circle cx="100" cy="100" r="96" id="ballBase" fill="#F2811D" stroke="#00000022" stroke-width="1"/>

          {{-- Pattern layer (secondary color) --}}
          <g id="patternLines" stroke="#1e2a4a" stroke-width="2.5" fill="none" stroke-linejoin="round" opacity="0.9"></g>

          {{-- Shading overlay for a 3D look --}}
          <circle cx="100" cy="100" r="96" fill="url(#ballShade)"/>

          {{-- Emblem badge --}}
          <g id="emblemGroup" transform="translate(100,100) rotate(45)">
            <rect x="-22" y="-22" width="44" height="44" rx="5" fill="#1a1f2e"/>
            <text id="monogramText" x="0" y="7" transform="rotate(-45)" text-anchor="middle" fill="#fff" font-family="DM Sans, sans-serif" font-weight="900" font-size="16">KC</text>
          </g>

          {{-- Curved player name --}}
          <path id="nameArc" d="M 32,148 A 68,68 0 0,1 168,148" fill="none"/>
          <text font-family="DM Sans, sans-serif" font-weight="800" font-size="13" fill="#ffffff" letter-spacing="2">
            <textPath id="nameText" href="#nameArc" startOffset="50%" text-anchor="middle">YOUR NAME</textPath>
          </text>
        </svg>
      </div>
    </div>
  </div>

  <div class="flex gap-3 mt-4">
    <button onclick="alert('Mockup exported! (demo)')" class="btn-outline-dark w-full py-3 rounded-xl text-sm font-display font-black inline-flex items-center justify-center gap-2">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
      Export mockup
    </button>
  </div>
</div>

    {{-- RIGHT: Controls --}}
    <div class="space-y-6">

      {{-- 1. Base --}}
      <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h3 class="font-display font-black text-navy text-sm uppercase tracking-wider mb-4 flex items-center gap-2">
          <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
          1. Choose your base
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" id="baseOptions">
          @foreach([['Pro Match',79],['Training',39],['Club',109],['Premium',199]] as [$label,$price])
          <button type="button" onclick="selectBase(this,{{ $price }})"
                  class="base-btn border-2 rounded-xl p-3.5 text-left transition-all {{ $loop->first ? 'border-gold bg-gold/5' : 'border-gray-100' }}">
            <p class="font-display font-black text-navy text-sm">{{ $label }}</p>
            <p class="text-xs text-gray-400 font-medium mt-0.5">from ${{ $price }}</p>
          </button>
          @endforeach
        </div>
      </div>

      {{-- 2. Colors --}}
      <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h3 class="font-display font-black text-navy text-sm uppercase tracking-wider mb-4 flex items-center gap-2">
          <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485"/></svg>
          2. Colors
        </h3>
        <p class="text-[11px] font-black text-gray-400 uppercase tracking-wider mb-2">Primary</p>
        <div class="flex flex-wrap gap-2.5 mb-5" id="primaryColors">
          @foreach(['#F2811D','#3B82F6','#22C55E','#EF4444','#A855F7','#06B6D4','#F5B60A','#84CC16','#EC4899','#FFFFFF'] as $i => $c)
          <button type="button" onclick="selectColor(this,'primary','{{ $c }}')"
                  class="color-dot w-8 h-8 rounded-full border-2 {{ $i===0 ? 'border-navy' : 'border-transparent' }} {{ $c=='#FFFFFF' ? 'ring-1 ring-gray-200' : '' }}"
                  style="background:{{ $c }}"></button>
          @endforeach
        </div>
        <p class="text-[11px] font-black text-gray-400 uppercase tracking-wider mb-2">Secondary</p>
        <div class="flex flex-wrap gap-2.5" id="secondaryColors">
          @foreach(['#1e2a4a','#1f2937','#064e3b','#1e1b3a','#3b0764','#0c2d48','#1c3247','#052e16','#0f172a','#000000'] as $i => $c)
          <button type="button" onclick="selectColor(this,'secondary','{{ $c }}')"
                  class="color-dot w-8 h-8 rounded-full border-2 {{ $i===0 ? 'border-navy' : 'border-transparent' }}"
                  style="background:{{ $c }}"></button>
          @endforeach
        </div>
      </div>

      {{-- 3. Pattern --}}
      <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h3 class="font-display font-black text-navy text-sm uppercase tracking-wider mb-4 flex items-center gap-2">
          <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/></svg>
          3. Pattern / Template
        </h3>
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-2.5" id="patternOptions">
  @php
  $patterns = [
    ['key'=>'classic','label'=>'Classic'],
    ['key'=>'hex','label'=>'Hex'],
    ['key'=>'stripe','label'=>'Stripe'],
    ['key'=>'panel','label'=>'Panel'],
    ['key'=>'star','label'=>'Star'],
    ['key'=>'grid','label'=>'Grid'],
  ];
  @endphp
  @foreach($patterns as $i => $p)
  <button type="button" onclick="selectPattern(this,'{{ $p['key'] }}')"
          class="pattern-btn aspect-square rounded-xl border-2 {{ $i===1 ? 'border-gold bg-gold/5' : 'border-gray-100 bg-white' }} flex flex-col items-center justify-center gap-1.5 p-2 transition-all hover:border-gold/50">
    <svg class="w-7 h-7 text-navy/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      @switch($p['key'])
        @case('classic')
          <circle cx="12" cy="12" r="9" stroke-width="1.5"/><path stroke-width="1.5" d="M12 3v18M3 12h18"/>
          @break
        @case('hex')
          <path stroke-width="1.5" d="M12 3l7 4v10l-7 4-7-4V7z"/><path stroke-width="1.2" d="M12 3v18M5 7l7 5 7-5M5 17l7-5 7 5"/>
          @break
        @case('stripe')
          <circle cx="12" cy="12" r="9" stroke-width="1.5"/><path stroke-width="1.5" d="M4 8h16M4 12h16M4 16h16"/>
          @break
        @case('panel')
          <rect x="4" y="4" width="7" height="7" rx="1" stroke-width="1.5"/><rect x="13" y="4" width="7" height="7" rx="1" stroke-width="1.5"/><rect x="4" y="13" width="7" height="7" rx="1" stroke-width="1.5"/><rect x="13" y="13" width="7" height="7" rx="1" stroke-width="1.5"/>
          @break
        @case('star')
          <path stroke-width="1.5" stroke-linejoin="round" d="M12 2l2.6 6.9L22 10l-5.5 4.8L18 22l-6-4-6 4 1.5-7.2L2 10l7.4-1.1z"/>
          @break
        @case('grid')
          <path stroke-width="1.5" d="M3 9h18M3 15h18M9 3v18M15 3v18"/>
          @break
      @endswitch
    </svg>
    <span class="text-[10px] font-black text-navy/50 uppercase tracking-wide">{{ $p['label'] }}</span>
  </button>
  @endforeach
</div>
      </div>

      {{-- 4. Logo & Name --}}
      <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h3 class="font-display font-black text-navy text-sm uppercase tracking-wider mb-4 flex items-center gap-2">
          <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
          4. Logo & Name
        </h3>
        <div class="grid grid-cols-2 gap-4 mb-4">
          <div>
            <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Logo monogram (max 4)</label>
            <input type="text" id="monogramInput" maxlength="4" value="KC" oninput="updateMonogram(this.value)"
                   class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-bold uppercase"/>
          </div>
          <div>
            <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Player / club name</label>
            <input type="text" id="nameInput" value="YOUR NAME" oninput="updateName(this.value)"
                   class="w-full border-2 border-gray-100 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-gold font-bold uppercase"/>
          </div>
        </div>
        <button type="button" class="w-full border-2 border-dashed border-gray-200 rounded-xl py-3 text-sm text-gray-400 font-semibold flex items-center justify-center gap-2 hover:border-gold hover:text-gold transition-colors">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5m0 0l5 5m-5-5v12"/></svg>
          Upload your own logo (PNG/SVG) — demo
        </button>
      </div>

      {{-- Price + Order --}}
      <div class="bg-white rounded-2xl border border-gray-100 p-6 flex items-center justify-between flex-wrap gap-4">
        <div>
          <p class="text-xs font-black text-gray-400 uppercase tracking-wider mb-1">Your ball, your price</p>
          <p class="font-display font-black text-gold text-3xl" id="priceDisplay">$79</p>
          <p class="text-xs text-gray-400 font-medium mt-1">Free design proof in 24h</p>
        </div>
        <button onclick="orderBall()" class="btn-navy px-6 py-3.5 rounded-xl text-sm font-display font-black uppercase tracking-wider inline-flex items-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
          Order this ball
        </button>
      </div>
    </div>
  </div>
</main>

<style>
.ball-designer{
  width:380px;height:380px;position:relative;
  filter:drop-shadow(0 25px 50px rgba(0,0,0,.3));
}
.ball-svg{ display:block; transition:transform .2s ease; }
.ball-svg:hover{ transform:scale(1.02); }

/* ── Ambient shine glow behind ball ── */
.shine-glow{
  background:radial-gradient(circle at 50% 45%, rgba(201,151,42,.25) 0%, transparent 55%);
  animation:pulseGlow 3s ease-in-out infinite;
}
@keyframes pulseGlow{
  0%,100%{opacity:.6}
  50%{opacity:1}
}

/* ── Shimmering border frame ── */
.shine-frame{position:relative}
.shine-frame::before{
  content:'';position:absolute;inset:0;border-radius:24px;padding:2px;
  background:linear-gradient(120deg, transparent 30%, rgba(224,172,48,.6) 45%, #fff 50%, rgba(224,172,48,.6) 55%, transparent 70%);
  background-size:250% 250%;
  -webkit-mask:linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  -webkit-mask-composite:xor;mask-composite:exclude;
  animation:frameShine 5s linear infinite;
  pointer-events:none;z-index:15;
}
@keyframes frameShine{
  0%{background-position:200% 200%}
  100%{background-position:-200% -200%}
}

.color-dot.border-navy{box-shadow:0 0 0 2px #fff,0 0 0 4px #1A1F2E}
</style>

<script>
const CSRF = document.querySelector('meta[name=csrf-token]')?.content || '';
let currentBase = {label:'Pro Match', price:79};
let spinning = true;

function selectBase(btn, price){
  document.querySelectorAll('#baseOptions .base-btn').forEach(b=>b.classList.remove('border-gold','bg-gold/5'));
  document.querySelectorAll('#baseOptions .base-btn').forEach(b=>b.classList.add('border-gray-100'));
  btn.classList.remove('border-gray-100'); btn.classList.add('border-gold','bg-gold/5');
  currentBase.price = price;
  document.getElementById('priceDisplay').textContent = '$' + price;
}

function selectColor(btn, type, color){
  const wrap = type==='primary' ? document.getElementById('primaryColors') : document.getElementById('secondaryColors');
  wrap.querySelectorAll('.color-dot').forEach(d=>d.classList.remove('border-navy'));
  wrap.querySelectorAll('.color-dot').forEach(d=>d.classList.add('border-transparent'));
  btn.classList.remove('border-transparent'); btn.classList.add('border-navy');

  if(type==='primary'){
    document.getElementById('ballBase').setAttribute('fill', color);
  } else {
    document.getElementById('emblemGroup').querySelector('rect').setAttribute('fill', color);
    document.getElementById('patternLines').setAttribute('stroke', color);
  }
}
const patternShapes = {
  classic: '',
  hex: '<polygon points="100,45 135,65 135,105 100,125 65,105 65,65"/><polygon points="40,85 60,75 60,105 40,115 25,100"/><polygon points="160,85 140,75 140,105 160,115 175,100"/><polygon points="100,125 135,145 120,175 80,175 65,145"/>',
  stripe: '<line x1="20" y1="60" x2="180" y2="60"/><line x1="20" y1="100" x2="180" y2="100"/><line x1="20" y1="140" x2="180" y2="140"/>',
  panel: '<rect x="30" y="30" width="60" height="60"/><rect x="110" y="30" width="60" height="60"/><rect x="30" y="110" width="60" height="60"/><rect x="110" y="110" width="60" height="60"/>',
  star: '<polygon points="100,30 112,75 158,75 121,102 134,148 100,120 66,148 79,102 42,75 88,75"/>',
  grid: '<line x1="20" y1="70" x2="180" y2="70"/><line x1="20" y1="130" x2="180" y2="130"/><line x1="70" y1="20" x2="70" y2="180"/><line x1="130" y1="20" x2="130" y2="180"/>'
};

function selectPattern(btn, pattern){
  document.querySelectorAll('#patternOptions .pattern-btn').forEach(b=>{
    b.classList.remove('border-gold','bg-gold/5');
    b.classList.add('border-gray-100','bg-white');
  });
  btn.classList.remove('border-gray-100','bg-white');
  btn.classList.add('border-gold','bg-gold/5');

  const svg = document.getElementById('patternSvg');
  const lines = document.getElementById('patternLines');
  lines.innerHTML = patternShapes[pattern] || '';
  svg.style.opacity = pattern === 'classic' ? 0 : 0.9;
}

function updateMonogram(val){
  document.getElementById('monogramText').textContent = val.toUpperCase();
}
function updateName(val){
  document.getElementById('nameText').textContent = val.toUpperCase();
}

function resetDesigner(){
  document.getElementById('monogramInput').value = 'KC';
  document.getElementById('nameInput').value = 'YOUR NAME';
  updateMonogram('KC'); updateName('YOUR NAME');
  document.getElementById('ballBase').setAttribute('fill', '#F2811D');
  document.getElementById('emblemGroup').querySelector('rect').setAttribute('fill', '#1a1f2e');
  document.getElementById('patternLines').setAttribute('stroke', '#1e2a4a');
  document.getElementById('patternLines').innerHTML = '';
  document.querySelectorAll('.base-btn')[0].click();
  document.querySelectorAll('.pattern-btn')[0]?.click();
}

async function orderBall(){
  try{
    const r = await fetch('{{ route("customizer.order") }}', {
      method:'POST',
      headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
      body: JSON.stringify({
        base: currentBase, 
        monogram: document.getElementById('monogramInput').value,
        name: document.getElementById('nameInput').value,
        price: currentBase.price
      })
    });
    const d = await r.json();
    alert(d.message || 'Order request sent! We will contact you within 24h.');
  }catch(e){
    alert('Order request sent! (demo)');
  }
}
</script>
@endsection