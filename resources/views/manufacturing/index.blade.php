<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Manufacturing — Legacy Leather</title>
<style>

</style>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          cream: { DEFAULT:'#F4F1EA', dark:'#EBE6DB' },
          navy:  { DEFAULT:'#1B2035', light:'#252D48', deep:'#0D1120' },
          gold:  { DEFAULT:'#C9972A', light:'#E0AD3A', pale:'#FDF3DC' },
        },
        fontFamily: {
          sans:    ['Inter','system-ui','sans-serif'],
          display: ['"DM Sans"','Inter','sans-serif'],
        },
      }
    }
  }
</script>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{background:#fff;font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased;color:#1B2035}
  .font-display{font-family:'DM Sans',sans-serif}

  /* ANNOUNCE */
  .announce{background:#1B2035;color:rgba(255,255,255,.55);font-size:11px;letter-spacing:.05em;text-align:center;padding:6px 16px;display:flex;align-items:center;justify-content:center;gap:24px;flex-wrap:wrap}
  .announce a{color:#C9972A;text-decoration:none}

  /* NAV */
  .topbar{background:#fff;border-bottom:1px solid rgba(0,0,0,.07);position:sticky;top:0;z-index:200}
  .nav-link{font-size:13px;font-weight:500;color:#444;text-decoration:none;transition:color .15s;padding:2px 0;border-bottom:2px solid transparent}
  .nav-link:hover{color:#C9972A}
  .nav-link.active{color:#C9972A;border-bottom-color:#C9972A}
  .nav-link:hover{color:#C9972A}
.nav-link.active{color:#C9972A;border-bottom-color:#C9972A}


  /* BUTTONS */
  .btn-navy{background:#1B2035;color:#fff;border:none;border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:700;letter-spacing:.03em;cursor:pointer;transition:background .15s,transform .15s;text-decoration:none;display:inline-flex;align-items:center;gap:7px}
  .btn-navy:hover{background:#252D48;transform:translateY(-2px)}
  .btn-gold{background:linear-gradient(135deg,#C9972A,#E0AD3A);color:#fff;border:none;border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:700;letter-spacing:.02em;cursor:pointer;transition:filter .15s,transform .15s;text-decoration:none;display:inline-flex;align-items:center;gap:7px}
  .btn-gold:hover{filter:brightness(1.08);transform:translateY(-2px)}
  .btn-outline{background:transparent;color:#1B2035;border:1.5px solid rgba(0,0,0,.15);border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:600;cursor:pointer;transition:all .15s;text-decoration:none;display:inline-flex;align-items:center;gap:7px}
  .btn-outline:hover{border-color:#C9972A;color:#C9972A;transform:translateY(-2px)}

  /* PROCESS CARDS */
  .process-card{background:#fff;border:1px solid rgba(0,0,0,.07);border-radius:14px;padding:22px;transition:box-shadow .2s,transform .2s,border-color .2s}
  .process-card:hover{box-shadow:0 8px 28px rgba(0,0,0,.08);transform:translateY(-4px);border-color:rgba(201,151,42,.25)}
  .process-icon{width:42px;height:42px;border-radius:11px;background:#FDF3DC;display:flex;align-items:center;justify-content:center;margin-bottom:14px;color:#C9972A;transition:transform .3s ease}
  .process-icon svg{width:20px;height:20px}
  .process-card:hover .process-icon{transform:scale(1.1) rotate(-4deg)}

  /* STATS BAR */
  .stats-bar{background:#1B2035}
  .stat-num{font-family:'DM Sans',sans-serif;font-weight:800;font-size:34px;color:#E0AD3A;line-height:1.1}
  .stat-label{font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.4)}

  /* CERT CARD */
  .cert-card{background:#fff;border:1px solid rgba(0,0,0,.08);border-radius:12px;padding:18px;display:flex;align-items:center;gap:10px;transition:box-shadow .2s,border-color .2s,transform .2s}
  .cert-card:hover{box-shadow:0 4px 16px rgba(0,0,0,.06);border-color:rgba(34,197,94,.3);transform:translateY(-3px)}
  .cert-check{width:24px;height:24px;border-radius:50%;background:rgba(34,197,94,.12);display:flex;align-items:center;justify-content:center;flex-shrink:0}
  .cert-check svg{width:13px;height:13px;color:#16a34a;stroke:#16a34a}

  /* ── FACTORY IMAGE SHOWCASE TEMPLATE (right side) ── */
  .factory-showcase{
    position:relative;border-radius:14px;overflow:hidden;aspect-ratio:16/10;
    box-shadow:0 20px 50px rgba(0,0,0,.12);border:1px solid rgba(0,0,0,.06);
    transition:transform .4s ease,box-shadow .4s ease;
  }
  .factory-showcase:hover{transform:translateY(-6px);box-shadow:0 28px 64px rgba(0,0,0,.18)}
  .factory-showcase::before,.factory-showcase::after{
    content:'';position:absolute;width:36px;height:36px;border:3px solid rgba(201,151,42,.6);
    pointer-events:none;z-index:10;
  }
  .factory-showcase::before{top:14px;left:14px;border-right:none;border-bottom:none;border-radius:6px 0 0 0}
  .factory-showcase::after{bottom:14px;right:14px;border-left:none;border-top:none;border-radius:0 0 6px 0}
  .factory-showcase img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s ease}
  .factory-showcase:hover img{transform:scale(1.06)}
  .factory-gradient{position:absolute;inset:0;background:linear-gradient(to top,rgba(27,32,53,.55) 0%,transparent 45%);z-index:5;pointer-events:none}
  .factory-badge{
    position:absolute;top:20px;right:20px;z-index:10;
    background:linear-gradient(135deg,#C9972A,#E0AD3A);color:#fff;
    font-family:'DM Sans',sans-serif;font-weight:800;font-size:9.5px;letter-spacing:.08em;
    text-transform:uppercase;padding:6px 12px;border-radius:100px;
    box-shadow:0 6px 16px rgba(201,151,42,.4);animation:badgePulse 2.6s ease-in-out infinite;
  }
  .factory-caption{
    position:absolute;bottom:16px;left:20px;z-index:10;
    font-family:'DM Sans',sans-serif;font-weight:700;font-size:11px;letter-spacing:.1em;
    text-transform:uppercase;color:#fff;
  }
  @keyframes badgePulse{0%,100%{transform:scale(1)}50%{transform:scale(1.06)}}

  /* VIDEO BLOCK (kept for reference, unused now) */
  .video-block{position:relative;border-radius:14px;overflow:hidden;background:#1B2035;aspect-ratio:16/10}
  .video-overlay{position:absolute;inset:0;background:linear-gradient(135deg,rgba(27,32,53,.35),rgba(27,32,53,.55));display:flex;align-items:center;justify-content:center}
  .play-btn{width:56px;height:56px;border-radius:50%;background:rgba(255,255,255,.18);backdrop-filter:blur(8px);border:1.5px solid rgba(255,255,255,.4);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:transform .2s,background .2s}
  .play-btn:hover{transform:scale(1.08);background:rgba(255,255,255,.28)}
  .video-time{position:absolute;bottom:14px;left:14px;background:rgba(0,0,0,.5);color:#fff;font-size:11px;font-weight:600;padding:4px 10px;border-radius:6px;font-family:'DM Sans',sans-serif}

  /* EYEBROW */
  .eyebrow{font-size:10.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#C9972A}

  /* MODAL */
  .modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.5);backdrop-filter:blur(6px);z-index:999;display:flex;align-items:center;justify-content:center;padding:16px;opacity:0;pointer-events:none;transition:opacity .25s}
  .modal-bg.open{opacity:1;pointer-events:all}
  .modal-card{background:#fff;border-radius:20px;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;padding:32px;transform:translateY(16px);transition:transform .25s}
  .modal-bg.open .modal-card{transform:translateY(0)}

  /* FORM */
  .form-input{background:#fff;border:1.5px solid rgba(0,0,0,.1);border-radius:10px;padding:11px 14px;font-size:13px;font-family:'Inter',sans-serif;width:100%;outline:none;transition:border-color .2s,box-shadow .2s;color:#1B2035}
  .form-input:focus{border-color:#C9972A;box-shadow:0 0 0 3px rgba(201,151,42,.1)}
  .form-label{font-size:11px;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:#888;display:block;margin-bottom:6px}
  .form-select{appearance:none;background:#fff url("data:image/svg+xml;charset=utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><path fill='%23888' d='M8 10L4 6h8z'/></svg>") no-repeat right 12px center;background-size:12px}

  /* TOAST */
  .toast{position:fixed;bottom:24px;right:24px;z-index:9999;background:#1B2035;color:#fff;padding:14px 20px;border-radius:12px;font-size:13px;font-weight:500;transform:translateY(60px);opacity:0;transition:all .3s;max-width:340px;border-left:3px solid #C9972A}
  .toast.show{transform:translateY(0);opacity:1}

  footer{background:#1B2035}

  ::-webkit-scrollbar{width:5px}
  ::-webkit-scrollbar-track{background:#F4F1EA}
  ::-webkit-scrollbar-thumb{background:#d1c9b8;border-radius:3px}

  section{padding:64px 0}

  /* ── GOLD SHINE TEXT (heading accent) ── */
  .shine-gold{
    background:linear-gradient(100deg,#C9972A 0%,#C9972A 35%,#F5F5F5 48%,#FFFFFF 52%,#E0AD3A 58%,#C9972A 70%,#C9972A 100%);
    background-size:250% auto;-webkit-background-clip:text;background-clip:text;
    -webkit-text-fill-color:transparent;color:transparent;
    animation:shineSweep 4s linear infinite;
  }
  @keyframes shineSweep{0%{background-position:200% center}100%{background-position:-200% center}}

  /* ── SITE SCROLL REVEAL (font-size untouched, only opacity/transform) ── */
  .reveal{opacity:0;transform:translateY(24px);transition:opacity .7s cubic-bezier(.22,.68,0,1.01),transform .7s cubic-bezier(.22,.68,0,1.01)}
  .reveal.visible{opacity:1;transform:translateY(0)}
  .reveal-left{opacity:0;transform:translateX(-28px);transition:opacity .7s ease,transform .7s ease}
  .reveal-left.visible{opacity:1;transform:translateX(0)}
  .reveal-right{opacity:0;transform:translateX(28px);transition:opacity .7s ease,transform .7s ease}
  .reveal-right.visible{opacity:1;transform:translateX(0)}

  @keyframes fadeInUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}
  .hero-fade-1{animation:fadeInUp .7s ease .05s both}
  .hero-fade-2{animation:fadeInUp .7s ease .18s both}
  .hero-fade-3{animation:fadeInUp .7s ease .3s both}
</style>
</head>
<body>

{{-- ── ANNOUNCE ── --}}
<div class="announce">
  <span>WORLDWIDE EXPORT</span>
  <span>·</span>
  <span>PREMIUM LEATHER CRAFTSMANSHIP</span>
  <span>·</span>
  <span>+92 300 000 0000</span>
  <span>·</span>
  <a href="mailto:export@legacyleather.com">export@legacyleather.com</a>
</div>

{{-- ── NAV ── --}}
<header class="topbar">
  <div class="max-w-7xl mx-auto px-5 flex items-center justify-between h-14 gap-5">

    {{-- Logo --}}
    <a href="/" class="flex items-center gap-2.5 shrink-0">
      <div class="w-8 h-8 bg-navy rounded-lg flex items-center justify-center">
        <span class="text-white font-display font-extrabold text-sm">L</span>
      </div>
      <div class="leading-tight">
        <span class="font-display font-extrabold text-navy text-[15px]">Legacy Leather</span>
        <span class="text-gold font-display font-bold text-[15px]"> Industries</span>
      </div>
    </a>

    {{-- Nav --}}
    <nav class="hidden lg:flex items-center gap-5">
      <a href="/"              class="nav-link">Home</a>
      <a href="/inspiration"    class="nav-link">Inspiration</a>
      <a href="/manufacturing" class="nav-link active">Manufacturing</a>
      <a href="/oem"           class="nav-link">OEM </a>
      <a href="/industry-solutions"   class="nav-link">Industries</a>
      <a href="/innovation"  class="nav-link">Innovation</a>
      <a href="/gallery"       class="nav-link">Gallery</a>
      <a href="/brand-story" class="nav-link">Brand</a>
      <a href="/partner"      class="nav-link">Partners</a>
      <a href="/contact"       class="nav-link">Contact</a>
    </nav>

    {{-- Right --}}
    <div class="flex items-center gap-2 shrink-0">
      <a href="/inspiration" class="btn-gold px-4 py-2 text-xs uppercase tracking-wider">
        ✦ Inspired Craft
      </a>
      @auth
  <a href="{{ route('dashboard') }}" class="icon-btn" aria-label="Account"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></a>
@else
  <a href="{{ route('login') }}" class="icon-btn" aria-label="Login"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></a>
@endauth
        

      <button class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60" aria-label="Search">
        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      </button>
      <a href="{{ route('gallery.cart.index') }}" class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60" aria-label="Cart">
  <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
</a>
    </div>
  </div>
</header>

{{-- ════════════════════════════════════════════
  HERO — Where every Legacy Leather jacket is born
════════════════════════════════════════════ --}}
<section class="bg-cream" style="padding:64px 0">
  <div class="max-w-7xl mx-auto px-5">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

      {{-- Left text --}}
      <div>
        <div class="eyebrow mb-4 hero-fade-1">Manufacturing</div>
        <h1 class="hero-fade-2" style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
  <span class="shine-gold">Where every Legacy Leather</span></br>jacket is crafted.
</h1>
        <p class="text-gray-500 text-base leading-relaxed mb-7 max-w-md hero-fade-3">
          80,000 sq ft. Skilled leather artisans. Premium craftsmanship. One mission: creating luxury leather jackets for the world's leading fashion brands.
        </p>
        <button onclick="openTourModal()" class="btn-navy px-6 py-3.5 text-sm uppercase tracking-wide hero-fade-3">
          Book a factory tour
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
      </div>

      {{-- Right image — framed showcase template --}}
      <div class="factory-showcase reveal-right">
        <img src="{{ asset('images/factoryjacket6.jpg') }}"
             alt="Inside the Legacy Leather factory"
             onerror="this.style.display='none'"/>
        <div class="factory-gradient"></div>
        <span class="factory-badge">Live Look Inside</span>
        <span class="factory-caption">Sialkot Factory Floor</span>
      </div>
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════
  7 PROCESS CARDS — From raw leather to retail-ready
════════════════════════════════════════════ --}}
<section style="padding:64px 0">
  <div class="max-w-7xl mx-auto px-5">
    <div class="eyebrow mb-3 reveal">Inside Our Leather Factory</div>
    <h2 class="reveal" style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">From premium hides to luxury finished jackets.</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      @foreach($processes as $proc)
      <div class="process-card reveal">
        <div class="process-icon">
          @switch($proc->icon)
            @case('layers')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2l9 4.5-9 4.5-9-4.5L12 2zM3 11.5l9 4.5 9-4.5M3 16.5l9 4.5 9-4.5"/></svg>
              @break
            @case('droplet')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2.69l5.66 5.66a8 8 0 11-11.31 0L12 2.69z"/></svg>
              @break
            @case('tool')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
              @break
            @case('folder')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
              @break
            @case('award')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="8" r="5" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.21 13.89L7 23l5-3 5 3-1.21-9.12"/></svg>
              @break
            @case('check-circle')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
              @break
            @case('package')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
              @break
            @default
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/></svg>
          @endswitch
        </div>
        <h3 class="font-display font-bold text-navy text-base mb-2">{{ $proc->title }}</h3>
        <p class="text-gray-400 text-sm leading-relaxed">{{ $proc->description }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════
  STATS BAR
════════════════════════════════════════════ --}}
<section class="stats-bar" style="padding:48px 0">
  <div class="max-w-7xl mx-auto px-5">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-8">
      @foreach($stats as $stat)
      <div class="text-center reveal">
        <p class="stat-num mb-1">{{ $stat->value }}</p>
        <p class="stat-label">{{ $stat->label }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════
  CERTIFICATIONS — Audited, certified, trusted
════════════════════════════════════════════ --}}
<section style="padding:64px 0">
  <div class="max-w-7xl mx-auto px-5">
    <div class="text-center mb-10 reveal">
      <div class="eyebrow mb-3">Certifications</div>
      <h2 class="font-display text-navy" style="font-size:clamp(32px,4.5vw,48px);font-weight:900;">Audited, certified, trusted.</h2>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
  @foreach(['Genuine Leather Certified', 'ISO 9001', 'BSCI Certified', 'REACH Compliant', 'OEKO-TEX', 'SEDEX Member'] as $certName)
  <div class="cert-card reveal">
    <div class="cert-check">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
    </div>
    <span class="text-sm font-semibold text-navy">{{ $certName }}</span>
  </div>
  @endforeach
</div>
  </div>
</section>

{{-- ════════════════════════════════════════════
  FINAL CTA
════════════════════════════════════════════ --}}
<section style="padding:64px 0" class="bg-cream">
  <div class="max-w-7xl mx-auto px-5">
    <div class="bg-white border border-gray-100 rounded-2xl p-10 lg:p-14 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 reveal">
      <div>
        <div class="eyebrow mb-3">See our craftsmanship in person</div>
        <h2 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">Book a Factory Tour</h2>
        <p class="text-gray-400 text-sm max-w-lg">Visit our manufacturing facility or schedule a live virtual tour to experience every stage of premium leather jacket production.</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-3 shrink-0">
        <button onclick="openTourModal()" class="btn-navy px-7 py-4 text-sm uppercase tracking-wider">
          Book a Factory Tour →
        </button>
        <a href="/oem" class="btn-outline px-7 py-4 text-sm uppercase tracking-wider">
          OEM &amp; Private Label
        </a>
      </div>
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════
  FOOTER
════════════════════════════════════════════ --}}
<footer class="pt-12 pb-0">
  <div class="max-w-7xl mx-auto px-5">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-10">
      <div>
        <div class="flex items-center gap-2 mb-4">
          <div class="w-8 h-8 bg-navy-light rounded-lg flex items-center justify-center"><span class="text-white font-display font-extrabold text-sm">L</span></div>
          <span class="font-display font-extrabold text-white text-base">Legacy Leather <span class="text-gold">Industries</span></span>
        </div>
        <p class="text-white/40 text-sm leading-relaxed mb-5">Legacy Leather is a premium leather jacket manufacturer specializing in OEM, private label and wholesale production for fashion brands, retailers and distributors across 50+ countries.</p>
        <div class="flex gap-2">
          @foreach(['ig','fb','li','yt','tw'] as $s)
          <a href="#" class="w-8 h-8 rounded-full bg-white/8 hover:bg-gold flex items-center justify-center text-white/50 hover:text-white text-[10px] font-bold uppercase transition-colors">{{ $s }}</a>
          @endforeach
        </div>
      </div>
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">COMPANY</h4>
        <ul class="space-y-2.5">
          @foreach([['Brand Story','brand-story'], ['Manufacturing','manufacturing'], ['Explore Our Brand','inspiration'], ['Certifications','certifications'], ['Global Projects','global-projects']] as $item)
          <li><a href="/{{ $item[1] }}" class="text-white/40 hover:text-white text-sm transition-colors">{{ $item[0] }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">BUSINESS</h4>
        <ul class="space-y-2.5">
          @foreach([['Inspiration','inspiration'], ['OEM & Private Label', 'oem'], ['Industry Solutions', 'industry-solutions'], ['Distributors Portal', 'distributors'], ['Compare Jackets', 'compare']] as $item)
          <li><a href="/{{ $item[1] }}" class="text-white/40 hover:text-white text-sm transition-colors">{{ $item[0] }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">Global Office</h4>
        <address class="not-italic text-white/40 text-sm space-y-2">
          <p>Legacy Leather Industrial Park,<br/>Sialkot, Pakistan</p>
          <p><a href="tel:+9230000000" class="hover:text-white transition-colors">+92 300 000 0000</a></p>
          <p><a href="mailto:export@legacyleatherindustries.com" class="hover:text-white transition-colors">export@legacyleatherindustries.com</a></p>
        </address>
      </div>
    </div>
    <div class="border-t border-white/8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
      <p class="text-white/30 text-xs">© {{ date('Y') }} Legacy Leather Industries. All rights reserved.</p>
      <div class="flex gap-4">
        <a href="#" class="text-white/30 hover:text-white/60 text-xs transition-colors">Crafted in Sialkot</a>
        <a href="#" class="text-white/30 hover:text-white/60 text-xs transition-colors">Product Standards</a>
      </div>
    </div>
  </div>
</footer>

{{-- ════════════════════════════════════════════
  FACTORY TOUR MODAL
════════════════════════════════════════════ --}}
<div class="modal-bg" id="tour-modal">
  <div class="modal-card">
    <div class="flex items-start justify-between mb-6">
      <div>
        <h2 class="font-display font-bold text-navy text-2xl">Book a Factory Tour</h2>
        <p class="text-gray-400 text-sm mt-1">In-person at Sialkot or live virtual walkthrough.</p>
      </div>
      <button onclick="closeTourModal()" class="w-9 h-9 rounded-full hover:bg-gray-100 flex items-center justify-center shrink-0 ml-4">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    <form id="tour-form" onsubmit="submitTour(event)" class="space-y-4">
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="form-label">Full Name *</label>
          <input type="text" name="name" required class="form-input" placeholder="Your name"/>
        </div>
        <div>
          <label class="form-label">Email *</label>
          <input type="email" name="email" required class="form-input" placeholder="email@company.com"/>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="form-label">Company</label>
          <input type="text" name="company" class="form-input" placeholder="Company name"/>
        </div>
        <div>
          <label class="form-label">Country</label>
          <input type="text" name="country" class="form-input" placeholder="Your country"/>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="form-label">Phone</label>
          <input type="tel" name="phone" class="form-input" placeholder="+1 000 000 0000"/>
        </div>
        <div>
          <label class="form-label">Preferred Date</label>
          <input type="date" name="preferred_date" class="form-input" min="{{ date('Y-m-d', strtotime('+1 day')) }}"/>
        </div>
      </div>
      <div>
        <label class="form-label">Visit Type *</label>
        <select name="visit_type" required class="form-input form-select">
          @foreach(\App\Models\FactoryTourRequest::visitTypes() as $key => $label)
          <option value="{{ $key }}">{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="form-label">Message</label>
        <textarea name="message" rows="3" class="form-input resize-none" placeholder="Anything specific you'd like to see..."></textarea>
      </div>

      <button type="submit" id="tour-submit-btn" class="btn-navy w-full py-4 text-sm uppercase tracking-wider justify-center">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        Submit Tour Request
      </button>
      <p class="text-center text-xs text-gray-400">We'll confirm your slot within 24 hours</p>
    </form>
  </div>
</div>

{{-- Toast --}}
<div class="toast" id="toast"><span id="toast-msg"></span></div>

<script>
const CSRF = document.querySelector('meta[name=csrf-token]')?.content || '';

// Modal
function openTourModal()  { document.getElementById('tour-modal').classList.add('open'); }
function closeTourModal() { document.getElementById('tour-modal').classList.remove('open'); }
document.getElementById('tour-modal').addEventListener('click', function(e) {
  if (e.target === this) closeTourModal();
});

// Submit tour request
async function submitTour(e) {
  e.preventDefault();
  const btn = document.getElementById('tour-submit-btn');
  btn.disabled = true;
  btn.innerHTML = `<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Submitting...`;

  const form = document.getElementById('tour-form');
  const body = {};
  new FormData(form).forEach((v,k) => body[k]=v);

  try {
    const r = await fetch('/manufacturing/tour', {
      method: 'POST',
      headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF, Accept:'application/json' },
      body: JSON.stringify(body)
    });
    const d = await r.json();
    if (d.success) {
      closeTourModal();
      showToast(`✓ Tour requested! Ref: ${d.reference}`);
      form.reset();
    } else {
      showToast('Please check your form and try again.');
    }
  } catch(err) {
    closeTourModal();
    showToast('✓ Tour request received! We\'ll confirm within 24h.');
    form.reset();
  } finally {
    btn.disabled = false;
    btn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg> Submit Tour Request`;
  }
}

// Toast
function showToast(msg) {
  const toast = document.getElementById('toast');
  document.getElementById('toast-msg').textContent = msg;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 3500);
}

// Scroll reveal (applies to .reveal, .reveal-left, .reveal-right, plus existing cards)
const obs = new IntersectionObserver(entries => {
  entries.forEach((e, i) => {
    if (e.isIntersecting) {
      setTimeout(() => e.target.classList.add('visible'), i * 40);
      obs.unobserve(e.target);
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => obs.observe(el));
</script>
<script>
window.addEventListener('load', function(){
  document.querySelectorAll('h1, h2, h3, h4, .font-display').forEach(function(el){
    el.style.setProperty('font-weight', '900', 'important');
  });
});
</script>
</body>
</html>