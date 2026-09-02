<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Innovation Lab — Engineering the Future of Leather Jackets</title>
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
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,700&family=Inter:wght@300;400;500;600&display=optional" rel="stylesheet"/>

<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{background:#F4F1EA;font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased;color:#1B2035}
  .font-display{font-family:'DM Sans',sans-serif}

  /* ANNOUNCE */
  .announce{background:#1B2035;color:rgba(255,255,255,.55);font-size:11px;letter-spacing:.06em;text-align:center;padding:6px 16px;display:flex;align-items:center;justify-content:center;gap:32px;flex-wrap:wrap}

  /* NAV */
  .topbar{background:#fff;border-bottom:1px solid rgba(0,0,0,.07);position:sticky;top:0;z-index:200}
  .nav-link{font-size:13px;font-weight:500;color:#444;text-decoration:none;transition:color .15s}
  .nav-link:hover{color:#C9972A}
  .nav-link.active{color:#1B2035;font-weight:700}

  /* BUTTONS */
  .btn-gold{background:linear-gradient(135deg,#C9972A,#E0AD3A);color:#fff;border:none;border-radius:8px;font-family:'DM Sans',sans-serif;font-weight:700;letter-spacing:.02em;cursor:pointer;transition:filter .15s;text-decoration:none;display:inline-flex;align-items:center;gap:6px}
  .btn-gold:hover{filter:brightness(1.08)}

  /* HERO — now white/light to match site */
  .hero{background:#fff;min-height:calc(100vh - 110px);display:grid;grid-template-columns:1fr 1fr;align-items:center;gap:0}
  .hero-left{padding:80px 64px 80px 80px}
  .hero-right{padding:40px 64px 40px 0;display:flex;align-items:center;justify-content:center}
  .hero-img-box{background:#F5EDD8;border-radius:20px;overflow:hidden;width:100%;max-width:480px;aspect-ratio:1/0.85;display:flex;align-items:center;justify-content:center}
  .hero-img-box img{width:100%;height:100%;object-fit:cover;object-position:center}

  /* EYEBROW PILL */
  .eyebrow-pill{display:inline-flex;align-items:center;gap:8px;border:1px solid rgba(0,0,0,.1);border-radius:100px;padding:6px 16px;margin-bottom:28px}
  .eyebrow-pill svg{width:14px;height:14px;color:#C9972A;stroke:#C9972A}
  .eyebrow-pill span{font-size:11px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(27,32,53,.55)}

  /* HERO HEADING */
  .hero-h1{font-family:'DM Sans',sans-serif;font-size:clamp(44px,5.5vw,64px);font-weight:800;line-height:1.08;color:#1B2035;margin-bottom:24px}
  .hero-h1 .gold{color:#C9972A}

  /* HERO DESC */
  .hero-desc{font-size:15px;color:rgba(27,32,53,.6);line-height:1.8;max-width:440px;margin-bottom:36px}

  /* HERO CTA */
  .btn-hero{background:transparent;color:#1B2035;border:1.5px solid rgba(0,0,0,.18);border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:700;font-size:14px;cursor:pointer;padding:13px 28px;display:inline-flex;align-items:center;gap:8px;transition:all .2s;text-decoration:none}
  .btn-hero:hover{background:rgba(0,0,0,.04);border-color:rgba(0,0,0,.3)}

  /* RESEARCH SECTION */
  .research-section{background:#F4F1EA;padding:80px 0}

  /* RESEARCH CARDS */
  .r-card{background:#fff;border:1px solid rgba(0,0,0,.07);border-radius:16px;padding:32px 28px;transition:box-shadow .25s,transform .2s,border-color .2s}
  .r-card:hover{box-shadow:0 10px 36px rgba(0,0,0,.09);transform:translateY(-3px);border-color:rgba(201,151,42,.2)}
  .r-icon{width:48px;height:48px;border-radius:12px;background:#1B2035;display:flex;align-items:center;justify-content:center;margin-bottom:20px}
  .r-icon svg{width:22px;height:22px;color:#C9972A;stroke:#C9972A}
  .r-title{font-family:'DM Sans',sans-serif;font-size:18px;font-weight:800;color:#1B2035;margin-bottom:10px;line-height:1.2}
  .r-desc{font-size:13.5px;color:#888;line-height:1.75}

  /* MODAL */
  .modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.55);backdrop-filter:blur(6px);z-index:999;display:flex;align-items:center;justify-content:center;padding:16px;opacity:0;pointer-events:none;transition:opacity .25s}
  .modal-bg.open{opacity:1;pointer-events:all}
  .modal-card{background:#fff;border-radius:20px;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;padding:36px;transform:translateY(16px);transition:transform .25s}
  .modal-bg.open .modal-card{transform:translateY(0)}

  /* FORM */
  .form-label{font-size:11px;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:#999;display:block;margin-bottom:6px}
  .form-input{background:#F4F1EA;border:1.5px solid transparent;border-radius:10px;padding:11px 14px;font-size:13px;font-family:'Inter',sans-serif;width:100%;outline:none;transition:border-color .2s,background .2s,box-shadow .2s;color:#1B2035}
  .form-input:focus{border-color:#C9972A;background:#fff;box-shadow:0 0 0 3px rgba(201,151,42,.1)}
  .form-input::placeholder{color:#bbb}
  .form-select{appearance:none;background:#F4F1EA url("data:image/svg+xml;charset=utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><path fill='%23888' d='M8 10L4 6h8z'/></svg>") no-repeat right 12px center;background-size:12px}
  .form-select:focus{background-color:#fff}
  .btn-submit{background:#1B2035;color:#fff;border:none;border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:700;font-size:14px;cursor:pointer;width:100%;padding:14px;transition:background .15s;display:flex;align-items:center;justify-content:center;gap:8px}
  .btn-submit:hover{background:#252D48}
  .btn-submit:disabled{opacity:.6;cursor:not-allowed}

  /* TOAST */
  .toast{position:fixed;bottom:24px;right:24px;z-index:9999;background:#1B2035;color:#fff;padding:14px 20px;border-radius:12px;font-size:13px;font-weight:500;transform:translateY(60px);opacity:0;transition:all .3s;max-width:340px;border-left:3px solid #C9972A}
  .toast.show{transform:translateY(0);opacity:1}

  /* SOCIAL */
  .soc-btn{width:34px;height:34px;border-radius:8px;border:1px solid rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;transition:background .15s;color:rgba(255,255,255,.4)}
  .soc-btn:hover{background:rgba(255,255,255,.08);color:#fff}
  .soc-btn svg{width:15px;height:15px}

  footer{background:#1B2035}
  ::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:#F4F1EA}::-webkit-scrollbar-thumb{background:#d1c9b8;border-radius:3px}

  @media(max-width:900px){
    .hero{grid-template-columns:1fr;min-height:auto}
    .hero-left{padding:60px 24px 40px}
    .hero-right{padding:0 24px 60px;justify-content:center}
    .hero-img-box{max-width:360px}
  }
  /*header shine css*/
  h1, h2, h3, .font-display{ 
  font-weight: 900 !important; 
  letter-spacing: -0.02em;
  -webkit-text-stroke: 0.4px currentColor;
}
</style>
</head>
<body>

{{-- ANNOUNCE --}}
<div class="announce">
  <span>WORLDWIDE EXPORT · PREMIUM LEATHER CRAFTSMANSHIP</span>
  <span>EN · USD</span>
  <span>+92 300 000 0000</span>
  <span>export@legacyleather.com</span>
</div>

{{-- NAV --}}
<header class="topbar">
  <div class="max-w-7xl mx-auto px-5 flex items-center justify-between h-14 gap-5">

    {{-- Logo --}}
    <a href="/" class="flex items-center gap-2.5 shrink-0">
      <div class="w-8 h-8 bg-navy rounded-lg flex items-center justify-center">
        <span class="text-white font-display font-extrabold text-sm">L</span>
      </div>
      <div class="leading-tight">
        <div class="font-display font-extrabold text-navy text-[15px] leading-none">LEGACY</div>
        <div class="font-display font-bold text-gold text-[10px] tracking-[.12em] leading-none mt-0.5">LEATHER</div>
      </div>
    </a>

    {{-- Nav --}}
    <nav class="hidden lg:flex items-center gap-5">
      <a href="/"             class="nav-link">Home</a>
      <a href="/inspiration"   class="nav-link">Inspiration</a>
      <a href="/manufacturing"class="nav-link">Manufacturing</a>
      <a href="/oem"          class="nav-link">OEM</a>
      <a href="/industry-solutions" class="nav-link">Industries</a>
      <a href="/innovation"   class="nav-link active">Innovation</a>
      <a href="/gallery"      class="nav-link">Gallery</a>
      <a href="/brand-story"        class="nav-link">Brand</a>
      <a href="/partner"      class="nav-link">Partner</a>
      <a href="/contact"      class="nav-link">Contact</a>
    </nav>

    {{-- Right --}}
    <div class="flex items-center gap-2 shrink-0">
      <button onclick="openModal()" class="btn-gold px-4 py-2 text-xs uppercase tracking-wider">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Request Quote
      </button>
      <button class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/50">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      </button>
      <a href="{{ route('gallery.cart.index') }}" class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60" aria-label="Cart">
  <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
</a>
    </div>
  </div>
</header>

{{-- ════════════════════════
  HERO — WHITE (matches site)
════════════════════════ --}}
<div class="hero">

  {{-- LEFT --}}
  <div class="hero-left">

    {{-- Eyebrow pill --}}
    <div class="eyebrow-pill">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
      </svg>
      <span>R&D · MATERIAL SCIENCE · TANNING TECHNOLOGY</span>
    </div>

    {{-- Heading --}}
    <h1 class="hero-h1"
     style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
     <span class="gold">Crafted For Brands<br/></span>
      <span class="gold">Built For Legacy</span><br/>
    </h1>

    {{-- Description --}}
    <p class="hero-desc">
      Our innovation lab combines material science, hide-tanning research and AI-assisted
      panel design to develop the next generation of biker, bomber and signature jackets
      — for the world's most demanding retailers and brands.
    </p>

    {{-- CTA --}}
    <a href="#" onclick="openModal(); return false;" class="btn-hero">
      Co-develop a custom jacket
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </a>
  </div>

  {{-- RIGHT — Jacket Image --}}
  <div class="hero-right">
    <div class="hero-img-box">
      <img src="{{ asset('images/factoryjacket8.jpg') }}"
           alt="Innovation Lab Leather Jacket"
           onerror="this.onerror=null;this.parentElement.style.background='linear-gradient(135deg,#F5EDD8,#EDE0C0)';this.style.display='none'"/>
    </div>
  </div>
</div>

{{-- ════════════════════════
  RESEARCH AREAS
════════════════════════ --}}
<div class="research-section">
  <div class="max-w-7xl mx-auto px-5">

    <h6 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
      Active research areas
    </h6>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

      @foreach($areas as $area)
      <div class="r-card">

        {{-- Icon --}}
        <div class="r-icon">
          @switch($area->icon)
            @case('layers')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 2l9 4.5-9 4.5-9-4.5L12 2zM3 11.5l9 4.5 9-4.5M3 16.5l9 4.5 9-4.5"/>
              </svg>
              @break
            @case('cpu')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <rect x="4" y="4" width="16" height="16" rx="2" stroke-width="2"/>
                <rect x="9" y="9" width="6" height="6" stroke-width="2"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 2v2M15 2v2M9 20v2M15 20v2M2 9h2M2 15h2M20 9h2M20 15h2"/>
              </svg>
              @break
            @case('wind')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9.59 4.59A2 2 0 1111 8H2m10.59 11.41A2 2 0 1014 16H2m15.73-8.27A2.5 2.5 0 1119.5 12H2"/>
              </svg>
              @break
            @case('droplet')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 2.69l5.66 5.66a8 8 0 11-11.31 0L12 2.69z"/>
              </svg>
              @break
            @case('flask')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 3h6m-6 0v6l-4 9a1 1 0 001 1h12a1 1 0 001-1l-4-9V3M9 3H7m8 0h2"/>
              </svg>
              @break
            @case('cpu2')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
              </svg>
              @break
            @default
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" stroke-width="2"/>
              </svg>
          @endswitch
        </div>

        <h3 class="r-title">{{ $area->title }}</h3>
        <p class="r-desc">{{ $area->description }}</p>
      </div>
      @endforeach

      {{-- Fallback --}}
      @if($areas->isEmpty())
      <div class="col-span-3 text-center py-16 bg-white rounded-2xl border border-gray-100">
        <p class="text-gray-400 text-sm">No research areas found. Run <code class="bg-gray-100 px-2 py-0.5 rounded">php artisan db:seed</code></p>
      </div>
      @endif

    </div>
  </div>
</div>

{{-- ════════════════════════
  FOOTER
════════════════════════ --}}
<footer class="pt-14 pb-0">
  <div class="max-w-7xl mx-auto px-5">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-10">

      {{-- Brand --}}
      <div>
        <div class="flex items-center gap-2.5 mb-4">
          <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center">
            <span class="text-white font-display font-extrabold text-sm">L</span>
          </div>
          <div>
            <div class="font-display font-extrabold text-white text-[15px] leading-none">LEGACY</div>
            <div class="font-display font-bold text-gold text-[10px] tracking-[.12em] leading-none mt-0.5">LEATHER</div>
          </div>
        </div>
        <p class="text-white/40 text-sm leading-relaxed mb-5">
          We craft custom leather jacket solutions for retailers, boutiques, fashion brands,
          distributors, and international buyers worldwide. OEM, private label and bulk
          production across 40+ countries.
        </p>
        <div class="flex gap-2">
          <a href="#" class="soc-btn" aria-label="Instagram">
            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
          </a>
          <a href="#" class="soc-btn" aria-label="Facebook">
            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
          </a>
          <a href="#" class="soc-btn" aria-label="LinkedIn">
            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
          </a>
          <a href="#" class="soc-btn" aria-label="Website">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
          </a>
        </div>
      </div>

      {{-- Company --}}
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">COMPANY</h4>
        <ul class="space-y-2.5">
          @foreach([['Brand Story','brand-story'], ['Manufacturing','manufacturing'], ['Explore Our Brand','inspiration'], ['Certifications','certifications'], ['Global Projects','global-projects'],] as $item)
          <li><a href="/{{ $item[1] }}" class="text-white/40 hover:text-white text-sm transition-colors">{{ $item[0] }}</a></li>
          @endforeach
        </ul>
      </div>

      {{-- Business --}}
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">Business</h4>
        <ul class="space-y-2.5">
          @foreach([
  ['Inspiration','inspiration'],
  ['OEM & Private Label', 'oem'],
  ['Industry Solutions', 'industry-solutions'],
  ['Distributor Portal', 'distributors'],
  ['Compare Jackets', 'compare'],
] as $item)
<li><a href="/{{ $item[1] }}" class="text-white/40 hover:text-white text-sm transition-colors">{{ $item[0] }}</a></li>
@endforeach
        </ul>
      </div>

      {{-- Global Office --}}
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">Global Office</h4>
        <address class="not-italic text-white/40 text-sm space-y-3 leading-relaxed">
          <div class="flex items-start gap-2">
            <svg class="w-4 h-4 text-gold shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span>Legacy Leather Industrial Park,<br/>Sialkot, Pakistan</span>
          </div>
          <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <a href="tel:+923000000000" class="hover:text-white transition-colors">+92 300 000 0000</a>
          </div>
          <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <a href="mailto:export@legacyleather.com" class="hover:text-white transition-colors">export@legacyleather.com</a>
          </div>
        </address>
      </div>
    </div>

    <div class="border-t border-white/8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
      <p class="text-white/30 text-xs">© {{ date('Y') }} Legacy Leather. All rights reserved.</p>
      <p class="text-white/30 text-xs">Crafted in Sialkot · Trusted Worldwide</p>
    </div>
  </div>
</footer>

{{-- ════════════════════════
  CO-DEVELOP MODAL
════════════════════════ --}}
<div class="modal-bg" id="collab-modal">
  <div class="modal-card">
    <div class="flex items-start justify-between mb-6">
      <div>
        <h2 class="font-display font-bold text-navy text-2xl">Co-develop a Custom Jacket</h2>
        <p class="text-gray-400 text-sm mt-1">Our innovation team will reach out within 48 hours.</p>
      </div>
      <button onclick="closeModal()" class="w-9 h-9 rounded-full hover:bg-gray-100 flex items-center justify-center shrink-0 ml-4 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    <form id="collab-form" onsubmit="submitCollab(event)" class="space-y-4">
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="form-label">Name *</label>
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
          <input type="text" name="company" class="form-input" placeholder="Brand / Retailer"/>
        </div>
        <div>
          <label class="form-label">Country</label>
          <input type="text" name="country" class="form-input" placeholder="Your country"/>
        </div>
      </div>
      <div>
        <label class="form-label">Project Type</label>
        <select name="project_type" class="form-input form-select">
          <option value="custom_jacket">Custom Signature Jacket</option>
          <option value="oem">OEM / Private Label</option>
          <option value="research">R&D Collaboration</option>
          <option value="smart_jacket">Smart Textile Prototype</option>
        </select>
      </div>
      <div>
        <label class="form-label">Message</label>
        <textarea name="message" rows="3" class="form-input resize-none"
                  placeholder="Tell us about your project idea..."></textarea>
      </div>
      <button type="submit" id="collab-btn" class="btn-submit">
        Send collaboration request
      </button>
      <p class="text-center text-xs text-gray-400">No obligation · NDA available on request</p>
    </form>
  </div>
</div>

{{-- Toast --}}
<div class="toast" id="toast"><span id="toast-msg"></span></div>

<script>
const CSRF = document.querySelector('meta[name=csrf-token]')?.content || '';

function openModal()  { document.getElementById('collab-modal').classList.add('open'); }
function closeModal() { document.getElementById('collab-modal').classList.remove('open'); }
document.getElementById('collab-modal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

async function submitCollab(e) {
  e.preventDefault();
  const btn  = document.getElementById('collab-btn');
  const orig = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = `<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Sending...`;

  const form = document.getElementById('collab-form');
  const body = {};
  new FormData(form).forEach((v, k) => body[k] = v);

  try {
    const r = await fetch('/innovation/collab', {
      method:  'POST',
      headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN':CSRF, Accept:'application/json' },
      body:    JSON.stringify(body),
    });
    const d = await r.json();
    if (d.success) {
      closeModal();
      showToast('✓ Request sent! Ref: ' + d.reference);
      form.reset();
    } else {
      showToast('Please check your details and try again.');
    }
  } catch (err) {
    closeModal();
    showToast('✓ Request received! Our team will contact you in 48 hours.');
    form.reset();
  } finally {
    btn.disabled = false;
    btn.innerHTML = orig;
  }
}

function showToast(msg) {
  const t = document.getElementById('toast');
  document.getElementById('toast-msg').textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3500);
}

// Scroll reveal for research cards
const obs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.style.opacity = '1';
      e.target.style.transform = 'translateY(0)';
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll('.r-card').forEach((el, i) => {
  el.style.opacity = '0';
  el.style.transform = 'translateY(20px)';
  el.style.transition = `opacity .5s ease ${i * 0.08}s, transform .5s ease ${i * 0.08}s`;
  obs.observe(el);
});
</script>
</body>
</html>