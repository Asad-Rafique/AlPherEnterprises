<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Legacy Leather — Global Custom Leather Jacket Manufacturer')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            cream:    { DEFAULT:'#F4EFE6', dark:'#EBE3D5' },
            navy:     { DEFAULT:'#1A1F2E', dark:'#12161F', light:'#242B3D' },
            gold:     { DEFAULT:'#C9972A', light:'#E0AC30', dark:'#A87B1E', pale:'#FDF3DC' },
            charcoal: '#2A2F3E',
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
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,700&family=Inter:wght@300;400;500;600&display=optional" rel="stylesheet"/>
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{background:#F4EFE6;-webkit-font-smoothing:antialiased}
    .font-display{font-family:'DM Sans',Inter,sans-serif}

    /* ANNOUNCE */
    .announce-bar{background:#1A1F2E;color:rgba(255,255,255,.55);font-size:11.5px;letter-spacing:.05em;padding:7px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px}
    .announce-bar .left{display:flex;align-items:center;gap:8px;font-weight:700}
    .announce-bar .right{display:flex;align-items:center;gap:20px;font-size:11px}
    .announce-bar .right span{display:flex;align-items:center;gap:5px}

    /* NAV */
    .nav-main{background:#F4EFE6;border-bottom:1px solid rgba(0,0,0,.08);position:sticky;top:0;z-index:200}
    .nav-inner{max-width:1400px;margin:0 auto;padding:0 24px;display:flex;align-items:center;justify-content:space-between;height:68px;gap:16px}

    /* LOGO */
    .logo-wrap{display:flex;align-items:center;gap:10px;text-decoration:none;flex-shrink:0}
    .logo-icon{width:42px;height:42px;background:#1A1F2E;border-radius:10px;display:flex;align-items:center;justify-content:center}
    .logo-icon span{color:#C9972A;font-family:'DM Sans',sans-serif;font-weight:900;font-size:20px;line-height:1}
    .logo-text .line1{font-family:'DM Sans',sans-serif;font-weight:900;font-size:17px;color:#1A1F2E;letter-spacing:.02em;line-height:1.2}
    .logo-text .line1 .gold{color:#C9972A}
    .logo-text .line2{font-family:'DM Sans',sans-serif;font-weight:700;font-size:9.5px;color:#999;letter-spacing:.2em;text-transform:uppercase;line-height:1}

    /* NAV LINKS */
    .nav-links{display:flex;align-items:center;gap:2px}
    .nav-link{color:#2A2F3E;font-size:13px;font-weight:500;text-decoration:none;padding:6px 10px;border-radius:8px;transition:all .15s;white-space:nowrap}
    .nav-link:hover{color:#C9972A;background:rgba(201,151,42,.08)}
    .nav-link.active{color:#C9972A;font-weight:700}

    /* NAV RIGHT */
    .nav-right{display:flex;align-items:center;gap:8px;flex-shrink:0}

    /* REQUEST QUOTE BTN */
    .btn-request{background:linear-gradient(135deg,#C9972A,#E0AC30);color:#fff;font-family:'DM Sans',sans-serif;font-weight:900;font-size:12px;letter-spacing:.06em;text-transform:uppercase;padding:10px 20px;border-radius:10px;border:none;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:filter .15s,transform .1s;box-shadow:0 4px 16px rgba(201,151,42,.35)}
    .btn-request:hover{filter:brightness(1.07);transform:translateY(-1px)}

    /* ICON BUTTONS */
    .icon-btn{width:38px;height:38px;border-radius:9px;background:rgba(0,0,0,.04);display:flex;align-items:center;justify-content:center;color:rgba(26,31,46,.5);border:none;cursor:pointer;transition:background .15s,color .15s;text-decoration:none}
    .icon-btn:hover{background:rgba(0,0,0,.08);color:#1A1F2E}
    .icon-btn svg{width:18px;height:18px}
    .cart-wrap{position:relative}
    .cart-count{position:absolute;top:-4px;right:-4px;width:18px;height:18px;background:#C9972A;border-radius:50%;color:#fff;font-size:10px;font-weight:900;display:flex;align-items:center;justify-content:center;font-family:'DM Sans',sans-serif}

    /* PAGE BUTTONS */
    .btn-gold{background:linear-gradient(135deg,#C9972A,#E0AC30);color:#fff;font-family:'DM Sans',sans-serif;font-weight:900;font-size:13px;letter-spacing:.05em;transition:filter .15s,transform .15s;box-shadow:0 4px 12px rgba(201,151,42,.3)}
    .btn-gold:hover{filter:brightness(1.07);transform:translateY(-2px)}
    .btn-outline-dark{border:2px solid #1A1F2E;color:#1A1F2E;font-family:'DM Sans',sans-serif;font-weight:800;font-size:13px;transition:all .15s}
    .btn-outline-dark:hover{background:#1A1F2E;color:#F4EFE6;transform:translateY(-2px)}

    /* COLORS */
    .bg-cream{background-color:#F4EFE6}
    .bg-cream-dark{background-color:#EBE3D5}
    .bg-navy{background-color:#1A1F2E}
    .bg-navy-light{background-color:#242B3D}

    /* CARDS */
    .cat-card{background:#fff;border:1.5px solid rgba(0,0,0,.06);border-radius:14px;transition:box-shadow .2s,transform .2s,border-color .2s}
    .cat-card:hover{box-shadow:0 6px 24px rgba(0,0,0,.1);transform:translateY(-2px);border-color:rgba(201,151,42,.3)}
    .prod-card{background:#fff;border:1.5px solid rgba(0,0,0,.06);border-radius:14px;overflow:hidden;transition:box-shadow .25s,transform .25s;cursor:pointer;display:block;text-decoration:none}
    .prod-card:hover{box-shadow:0 10px 40px rgba(0,0,0,.12);transform:translateY(-4px)}
    .prod-card img{width:100%;height:260px;object-fit:contain;background:#F8F4EE;padding:16px;transition:transform .3s}
    .prod-card:hover img{transform:scale(1.05)}

    .badge-new {background:#22c55e;color:#fff}
    .badge-sale{background:#ef4444;color:#fff}
    .badge-hot {background:#C9972A;color:#fff}

    .stat-card{background:#fff;border:1.5px solid rgba(0,0,0,.06);border-radius:14px;transition:transform .25s,box-shadow .25s}
    .stat-card:hover{transform:translateY(-3px);box-shadow:0 10px 30px rgba(0,0,0,.08)}
    .process-step{background:#fff;border:1.5px solid rgba(0,0,0,.07);border-radius:14px;transition:transform .25s,box-shadow .25s}
    .process-step:hover{transform:translateY(-3px);box-shadow:0 10px 30px rgba(0,0,0,.08)}
    .innov-card{background:#fff;border:1.5px solid rgba(0,0,0,.07);border-radius:14px;transition:all .2s}
    .innov-card:hover{border-color:rgba(201,151,42,.4);box-shadow:0 8px 24px rgba(0,0,0,.08);transform:translateY(-3px)}
    .cert-card{background:#fff;border:1.5px solid rgba(0,0,0,.07);border-radius:12px;transition:transform .25s,box-shadow .25s}
    .cert-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.07)}
    .test-card{background:#fff;border:1.5px solid rgba(0,0,0,.07);border-radius:14px;transition:transform .25s,box-shadow .25s}
    .test-card:hover{transform:translateY(-3px);box-shadow:0 10px 30px rgba(0,0,0,.08)}

    .footer-main{background:#EBE3D5;border-top:1px solid rgba(0,0,0,.1)}
    .footer-bottom{background:#1A1F2E}
    .customizer-section{background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 8px 40px rgba(0,0,0,.1)}
    .map-section{background:#1A1F2E;border-radius:16px;overflow:hidden}
    .cta-final{background:#fff;border:1.5px solid rgba(0,0,0,.08);border-radius:20px}
    .star{color:#C9972A}

    ::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:#F4EFE6}::-webkit-scrollbar-thumb{background:#C9972A;border-radius:3px}

    /* ── SCROLL REVEAL ANIMATION SYSTEM ── */
    .reveal{opacity:0;transform:translateY(28px);transition:opacity .7s cubic-bezier(.22,.68,0,1.01), transform .7s cubic-bezier(.22,.68,0,1.01)}
    .reveal.visible{opacity:1;transform:translateY(0)}
    .reveal-scale{opacity:0;transform:scale(.94);transition:opacity .6s ease, transform .6s ease}
    .reveal-scale.visible{opacity:1;transform:scale(1)}
    .reveal-left{opacity:0;transform:translateX(-32px);transition:opacity .7s ease, transform .7s ease}
    .reveal-left.visible{opacity:1;transform:translateX(0)}
    .reveal-right{opacity:0;transform:translateX(32px);transition:opacity .7s ease, transform .7s ease}
    .reveal-right.visible{opacity:1;transform:translateX(0)}

    @keyframes fadeInUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}
    .hero-fade-1{animation:fadeInUp .7s ease .05s both}
    .hero-fade-2{animation:fadeInUp .7s ease .18s both}
    .hero-fade-3{animation:fadeInUp .7s ease .3s both}
    .hero-fade-4{animation:fadeInUp .7s ease .42s both}
    .hero-fade-5{animation:fadeInUp .7s ease .54s both}

    @keyframes floatY{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
    .float-slow{animation:floatY 5s ease-in-out infinite}

    .mobile-menu-btn{display:none}
    .nav-links{display:flex}
    @media (max-width: 1450px){
      .nav-links{display:none !important}
      .mobile-menu-btn{display:flex !important}
    }
    .mobile-drawer{
      position:fixed;top:0;right:-320px;width:300px;height:100vh;background:#fff;
      box-shadow:-10px 0 40px rgba(0,0,0,.15);z-index:999;transition:right .3s ease;
      padding:24px;overflow-y:auto;
    }
    .mobile-drawer.open{right:0}
    .mobile-drawer-link{
      display:block;padding:14px 12px;color:#1A1F2E;font-weight:800;font-size:14px;
      text-decoration:none;border-bottom:1px solid rgba(0,0,0,.06);
    }
    .mobile-drawer-link:hover{color:#C9972A}
    .mobile-overlay{position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:998;display:none}
    .mobile-overlay.open{display:block}
    /* ── GOLD SHINE (for headings) ── */
    .shine-gold{
      background: linear-gradient(100deg,#C9972A 0%,#C9972A 35%,#F5F5F5 48%,#FFFFFF 52%,#E0AC30 58%,#C9972A 70%,#C9972A 100%);
      background-size: 250% auto;
      -webkit-background-clip: text; background-clip: text;
      -webkit-text-fill-color: transparent; color: transparent;
      animation: shineSweep 4s linear infinite;
      font-weight: 900 !important;
    }
    @keyframes shineSweep{
      0%{background-position:200% center}
      100%{background-position:-200% center}
    }

    /* Section heading base weight boost site-wide */
    h1, h2, h3, .font-display{ 
      font-weight: 1000 !important; 
      letter-spacing: -0.02em;
      -webkit-text-stroke: 0.5px currentColor;
    }
    .shine-text{
      background: linear-gradient(
        100deg,
        #C9972A 0%,
        #C9972A 35%,
        #F5F5F5 48%,
        #FFFFFF 52%,
        #E0AC30 58%,
        #C9972A 70%,
        #C9972A 100%
      );
      background-size: 250% auto;
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      color: transparent;
      animation: shineSweep 4s linear infinite;
      font-weight: 900;
    }

    .shine-text-black{
      background: linear-gradient(
        100deg,
        #000000 0%,
        #000000 35%,
        #DADADA 48%,
        #FFFFFF 52%,
        #C0C0C0 58%,
        #000000 70%,
        #000000 100%
      );
      background-size: 250% auto;
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      color: transparent;
      animation: shineSweep 4s linear infinite;
      font-weight: 900;
    }
  </style>
  @stack('head')
</head>
<body class="font-sans">

{{-- ANNOUNCE BAR --}}
<div class="announce-bar">
  <div class="left">
    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
    <span>WORLDWIDE EXPORT · HANDCRAFTED LEATHER JACKETS</span>
  </div>
  <div class="right">
    <span>EN · USD</span>
    <span>
      <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
      +92 300 000 0000
    </span>
    <span>
      <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
      export@legacyleather.com
    </span>
  </div>
</div>

{{-- NAV --}}
<nav class="nav-main">
  <div class="nav-inner">
    <a href="{{ route('home') }}" class="logo-wrap">
      <div class="logo-icon"><span>L</span></div>
      <div class="logo-text">
        <div class="line1">LEGACY <span class="gold">LEATHER</span></div>
        <div class="line2">Global Custom Manufacturing</div>
      </div>
    </a>
    <div class="nav-links">
      <a href="{{ route('home') }}"            class="nav-link">Home</a>
      <a href="{{ route('inspiration') }}"        class="nav-link">Inspiration</a>
      <a href="{{ route('manufacturing') }}"   class="nav-link">Manufacturing</a>
      <a href="{{ route('oem') }}"             class="nav-link">OEM</a>
      <a href="{{ route('industries') }}"      class="nav-link">Industries</a>
      <a href="{{ route('innovation') }}"      class="nav-link">Innovation</a>
      <a href="{{ route('gallery') }}"         class="nav-link">Gallery</a>
      <a href="{{ route('brand-story') }}"     class="nav-link">Brand</a>
      <a href="{{ route('partner') }}"   class="nav-link">Partner</a>
      <a href="{{ route('contact') }}"         class="nav-link">Contact</a>
    </div>
    <div class="nav-right">
  {{-- Hamburger — right before Request Quote --}}
  <button class="mobile-menu-btn icon-btn" onclick="document.getElementById('mobileDrawer').classList.add('open');document.getElementById('mobileOverlay').classList.add('open')" aria-label="Menu" style="display:none">
    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
  </button>

  <a href="#" onclick="document.getElementById('quote-modal').classList.remove('hidden');return false;" class="btn-request">
    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    Request Quote
  </a>
      @auth
  <a href="{{ route('dashboard') }}" class="icon-btn" aria-label="Account"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></a>
@else
  <a href="{{ route('login') }}" class="icon-btn" aria-label="Login"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></a>
@endauth
    {{-- Search — functional input toggle --}}
    <div class="relative">
        <button onclick="document.getElementById('search-box').classList.toggle('hidden')" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-gray-600" aria-label="Search">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </button>
        <div id="search-box" class="hidden absolute right-0 top-10 bg-white border border-[#E7E9ED] rounded-lg shadow-lg p-2 z-50">
            <input type="text" placeholder="Search jackets..." class="w-56 px-3 py-2 text-sm border border-[#E7E9ED] rounded outline-none focus:border-[#D9A441]" onkeydown="if(event.key==='Enter'){window.location.href='/gallery?search='+encodeURIComponent(this.value)}"/>
        </div>
    </div>

      <a href="{{ route('gallery.cart.index') }}" class="icon-btn" aria-label="Cart">
  <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
</a>
      <span style="font-size:12px;font-weight:700;color:#1A1F2E;cursor:default;font-family:'DM Sans',sans-serif;">Cart</span>
    </div>
  </div>
</div>
</nav>
<div class="mobile-overlay" id="mobileOverlay" onclick="document.getElementById('mobileDrawer').classList.remove('open');this.classList.remove('open')"></div>
<div class="mobile-drawer" id="mobileDrawer">
  <div class="flex items-center justify-between mb-6">
    <span class="font-display font-black text-navy text-base">Menu</span>
    <button onclick="document.getElementById('mobileDrawer').classList.remove('open');document.getElementById('mobileOverlay').classList.remove('open')" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
  </div>
  <a href="{{ route('home') }}" class="mobile-drawer-link">Home</a>
  <a href="{{ route('inspiration') }}" class="mobile-drawer-link">Inspiration</a>
  <a href="{{ route('manufacturing') }}" class="mobile-drawer-link">Manufacturing</a>
  <a href="{{ route('oem') }}" class="mobile-drawer-link">OEM</a>
  <a href="{{ route('industries') }}" class="mobile-drawer-link">Industries</a>
  <a href="{{ route('innovation') }}" class="mobile-drawer-link">Innovation</a>
  <a href="{{ route('gallery') }}" class="mobile-drawer-link">Gallery</a>
  <a href="{{ route('brand-story') }}" class="mobile-drawer-link">Brand</a>
  <a href="{{ route('partner') }}" class="mobile-drawer-link">Partner</a>
  <a href="{{ route('contact') }}" class="mobile-drawer-link">Contact</a>
</div>
@yield('content')

{{-- QUOTE MODAL --}}
<div id="quote-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
  <div class="bg-white rounded-2xl w-full max-w-lg p-8 relative shadow-2xl">
    <button onclick="document.getElementById('quote-modal').classList.add('hidden')"
            class="absolute top-4 right-4 w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <div class="flex items-center gap-3 mb-6">
      <div class="w-10 h-10 rounded-xl bg-gold/10 flex items-center justify-center">
        <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      </div>
      <div>
        <h3 class="font-display font-black text-xl text-navy">Request Wholesale Quote</h3>
        <p class="text-gray-400 text-xs font-medium">Reply within 24 hours with free design proof</p>
      </div>
    </div>
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 mb-4 text-sm font-medium">{{ session('success') }}</div>
    @endif
    <form action="{{ route('quote.store') }}" method="POST" class="space-y-3">
      @csrf
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Full Name *</label>
          <input type="text" name="name" required class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-gold transition-colors font-medium" placeholder="Your name"/>
        </div>
        <div>
          <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Email *</label>
          <input type="email" name="email" required class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-gold transition-colors font-medium" placeholder="email@company.com"/>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Company</label>
          <input type="text" name="company" class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-gold transition-colors font-medium" placeholder="Company name"/>
        </div>
        <div>
          <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Country</label>
          <input type="text" name="country" class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-gold transition-colors font-medium" placeholder="Your country"/>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Product Type</label>
          <select name="product_type" class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-gold font-medium">
            <option value="">Select type</option>
            <option>Classic Leather Jacket</option>
            <option>Designer Collection</option>
            <option>Custom OEM</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Quantity</label>
          <input type="number" name="quantity" min="500" class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-gold transition-colors font-medium" placeholder="Min. 500"/>
        </div>
      </div>
      <div>
        <label class="block text-xs font-black text-navy/50 uppercase tracking-wider mb-1.5">Message</label>
        <textarea name="message" rows="3" class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-gold resize-none transition-colors font-medium" placeholder="Any specific requirements..."></textarea>
      </div>
      <button type="submit" class="btn-gold w-full py-3.5 rounded-xl text-sm uppercase tracking-widest font-display font-black">Submit Quote Request →</button>
    </form>
  </div>
</div>

{{-- FOOTER --}}
<footer class="footer-main pt-16 pb-0">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12">
      <div>
        <div class="flex items-center gap-3 mb-5">
          <div class="w-9 h-9 bg-navy rounded-lg flex items-center justify-center"><span class="text-gold font-display font-black text-base">L</span></div>
          <div class="font-display font-black text-navy text-base">LEGACY <span class="text-gold">LEATHER</span></div>
        </div>
        <p class="text-sm text-navy/60 font-medium leading-relaxed mb-5">
We manufacture premium genuine leather jackets for fashion brands, wholesalers, retailers, distributors, and private label clients across 50+ countries.
</p>
        <div class="flex gap-2">
          <a href="#" class="w-9 h-9 rounded-full bg-navy/8 hover:bg-gold flex items-center justify-center transition-colors group" aria-label="Instagram">
            <svg class="w-4 h-4 text-navy group-hover:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
          </a>
          <a href="#" class="w-9 h-9 rounded-full bg-navy/8 hover:bg-gold flex items-center justify-center transition-colors group" aria-label="LinkedIn">
            <svg class="w-4 h-4 text-navy group-hover:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
          </a>
          <a href="#" class="w-9 h-9 rounded-full bg-navy/8 hover:bg-gold flex items-center justify-center transition-colors group" aria-label="YouTube">
            <svg class="w-4 h-4 text-navy group-hover:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
          </a>
          <a href="#" class="w-9 h-9 rounded-full bg-navy/8 hover:bg-gold flex items-center justify-center transition-colors group" aria-label="Facebook">
            <svg class="w-4 h-4 text-navy group-hover:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
          </a>
        </div>
      </div>
      <div>
        <h4 class="font-display font-black text-navy text-sm uppercase tracking-wider mb-4">Company</h4>
        <ul class="space-y-2.5">
          @foreach([
    ['Brand Story','brand-story'],
    ['Manufacturing','manufacturing'],
    ['Explore Our Brand','inspiration'],
    ['Certifications','certifications'],
    ['Global Projects','global-projects']
] as [$label,$route])
          <li><a href="{{ route($route) }}" class="text-sm text-navy/60 hover:text-gold transition-colors font-medium">{{ $label }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h4 class="font-display font-black text-navy text-sm uppercase tracking-wider mb-4">Business</h4>
        <ul class="space-y-2.5">
          @foreach([['Inspiration','inspiration'],['OEM & Private Label','oem'],['Industry Solutions','industries'],['Distributors Portal','distributors.index'],['Compare Jackets','compare.index']] as [$label,$route])
          <li><a href="{{ route($route) }}" class="text-sm text-navy/60 hover:text-gold transition-colors font-medium">{{ $label }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h4 class="font-display font-black text-navy text-sm uppercase tracking-wider mb-4">Global Office</h4>
        <address class="not-italic space-y-3 text-sm text-navy/60">
          <div class="flex items-start gap-2"><svg class="w-4 h-4 text-gold shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg><span class="font-medium"> Legacy Leather Industrial Park,<br/>Sialkot, Pakistan</span></div>
          <div class="flex items-center gap-2"><svg class="w-4 h-4 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg><a href="tel:+925230000000" class="hover:text-gold transition-colors font-medium">+92 52 300 0000</a></div>
          <div class="flex items-center gap-2"><svg class="w-4 h-4 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg><a href="mailto:sales@legacyleather.com" class="hover:text-gold transition-colors font-medium">sales@legacyleather.com</a></div>
        </address>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
      <p class="text-xs text-white/40 font-medium">© {{ date('Y') }} Legacy Leather. All rights reserved.</p>
      <div class="flex gap-5">
        <a href="#" class="text-xs text-white/40 hover:text-white/70 transition-colors font-medium">Privacy Policy</a>
        <a href="#" class="text-xs text-white/40 hover:text-white/70 transition-colors font-medium">Product Standards</a>
      </div>
    </div>
  </div>
</footer>

@stack('scripts')
<script>
  @if(session('success'))
  document.getElementById('quote-modal').classList.remove('hidden');
  @endif
  document.getElementById('quote-modal').addEventListener('click',function(e){if(e.target===this)this.classList.add('hidden')});

  // ── SITE-WIDE SCROLL REVEAL ──
  // Auto-tags common card/section classes with .reveal so every page gets
  // consistent scroll-in animation without needing manual markup everywhere.
  document.addEventListener('DOMContentLoaded', function () {
    const autoTagSelectors = [
      '.stat-card', '.cat-card', '.prod-card', '.innov-card',
      '.cert-card', '.test-card', '.process-step'
    ];
    document.querySelectorAll(autoTagSelectors.join(',')).forEach(el => {
      if (!el.classList.contains('reveal') && !el.classList.contains('reveal-left') && !el.classList.contains('reveal-right') && !el.classList.contains('reveal-scale')) {
        el.classList.add('reveal');
      }
    });

    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry, i) => {
        if (entry.isIntersecting) {
          setTimeout(() => entry.target.classList.add('visible'), i * 40);
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale').forEach(el => {
      revealObserver.observe(el);
    });
  });
</script>
</body>
</html>