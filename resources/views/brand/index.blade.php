<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>About ProSphere — Sialkot-stitched. Designed by you.</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          cream: { DEFAULT:'#F4EFE6', dark:'#EBE3D5' },
          navy:  { DEFAULT:'#1A1F2E', light:'#252D48' },
          gold:  { DEFAULT:'#C9972A', light:'#E0AC30' },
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
  body{background:#F4EFE6;font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased;color:#1A1F2E}
  .font-display{font-family:'DM Sans',sans-serif}

  /* ANNOUNCE */
  .announce{background:#1A1F2E;color:rgba(255,255,255,.55);font-size:11px;letter-spacing:.05em;padding:6px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:6px}
  .announce .left{font-weight:700}
  .announce .right{display:flex;align-items:center;gap:20px;font-size:11px}
  /*header font css*/
  h1, h2, h3, .font-display{ 
  font-weight: 900 !important; 
  letter-spacing: -0.02em;
  -webkit-text-stroke: 0.4px currentColor;
}

  /* NAV */
  .topbar{background:#F4EFE6;border-bottom:1px solid rgba(0,0,0,.08);position:sticky;top:0;z-index:200}
  .nav-inner{max-width:1280px;margin:0 auto;padding:0 24px;display:flex;align-items:center;justify-content:space-between;height:64px;gap:12px}
  .logo-wrap{display:flex;align-items:center;gap:10px;text-decoration:none;flex-shrink:0}
  .logo-icon{width:40px;height:40px;background:#1A1F2E;border-radius:10px;display:flex;align-items:center;justify-content:center}
  .logo-icon span{color:#C9972A;font-family:'DM Sans',sans-serif;font-weight:900;font-size:18px;line-height:1}
  .logo-text .t1{font-family:'DM Sans',sans-serif;font-weight:900;font-size:16px;color:#1A1F2E;letter-spacing:.01em;line-height:1.2}
  .logo-text .t1 .g{color:#C9972A}
  .logo-text .t2{font-family:'DM Sans',sans-serif;font-weight:600;font-size:9px;color:#aaa;letter-spacing:.18em;text-transform:uppercase;line-height:1}

  .nav-links{display:flex;align-items:center;gap:2px}
  .nav-link{color:#444;font-size:13px;font-weight:500;text-decoration:none;padding:5px 9px;border-radius:7px;transition:all .15s;white-space:nowrap}
  .nav-link:hover{color:#C9972A;background:rgba(201,151,42,.08)}
  .nav-link.active{color:#1A1F2E;font-weight:700}

  .nav-right{display:flex;align-items:center;gap:8px;flex-shrink:0}
  .btn-req{background:linear-gradient(135deg,#C9972A,#E0AC30);color:#fff;font-family:'DM Sans',sans-serif;font-weight:800;font-size:12px;letter-spacing:.04em;text-transform:uppercase;padding:9px 18px;border-radius:9px;border:none;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:5px;box-shadow:0 4px 14px rgba(201,151,42,.35);transition:filter .15s}
  .btn-req:hover{filter:brightness(1.07)}
  .icon-btn{width:36px;height:36px;border-radius:8px;background:rgba(0,0,0,.04);display:flex;align-items:center;justify-content:center;color:rgba(26,31,46,.45);border:none;cursor:pointer;transition:all .15s;text-decoration:none;position:relative}
  .icon-btn:hover{background:rgba(0,0,0,.08);color:#1A1F2E}
  .icon-btn svg{width:17px;height:17px}
  .cart-badge{position:absolute;top:-4px;right:-4px;width:17px;height:17px;background:#C9972A;border-radius:50%;color:#fff;font-size:9px;font-weight:800;display:flex;align-items:center;justify-content:center;font-family:'DM Sans',sans-serif}
  .cart-label{font-size:13px;font-weight:600;color:#1A1F2E;font-family:'DM Sans',sans-serif}

  /* ── 360° ROTATING BALL ─────────────────────────────── */
  .ball-stage{width:280px;height:280px;display:flex;align-items:center;justify-content:center;perspective:900px;cursor:grab;user-select:none;flex-shrink:0}
  .ball-stage:active{cursor:grabbing}
  .ball-3d{width:100%;height:100%;position:relative;transform-style:preserve-3d;animation:spin360 9s linear infinite;will-change:transform}
  .ball-3d.paused{animation-play-state:paused}
  .ball-3d.dragging{animation:none!important}
  .ball-3d img{width:100%;height:100%;object-fit:contain;border-radius:50%;display:block;filter:drop-shadow(0 24px 48px rgba(0,0,0,.18)) drop-shadow(0 4px 12px rgba(0,0,0,.12))}
  @keyframes spin360{
    0%  {transform:rotateY(0deg)   rotateX(6deg)}
    25% {transform:rotateY(90deg)  rotateX(4deg)}
    50% {transform:rotateY(180deg) rotateX(6deg)}
    75% {transform:rotateY(270deg) rotateX(4deg)}
    100%{transform:rotateY(360deg) rotateX(6deg)}
  }

  /* IMAGE CARD */
  .img-card{background:#fff;border-radius:18px;padding:32px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 24px rgba(0,0,0,.08);border:1px solid rgba(0,0,0,.06);width:340px;min-height:340px;flex-shrink:0}

  /* EYEBROW */
  .eyebrow{font-size:11px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:#C9972A}

  /* PROMISE BULLET */
  .promise-item{display:flex;align-items:flex-start;gap:8px;font-size:14px;color:#555;line-height:1.6;margin-bottom:10px}
  .promise-dot{width:5px;height:5px;border-radius:50%;background:#C9972A;margin-top:8px;flex-shrink:0}

  /* STAT CARD */
  .stat-card{background:#fff;border:1px solid rgba(0,0,0,.07);border-radius:14px;padding:28px 24px;flex:1;min-width:200px;transition:box-shadow .2s}
  .stat-card:hover{box-shadow:0 6px 24px rgba(0,0,0,.09)}
  .stat-icon{width:40px;height:40px;border-radius:10px;background:rgba(201,151,42,.1);display:flex;align-items:center;justify-content:center;margin-bottom:16px}
  .stat-icon svg{width:20px;height:20px;color:#C9972A;stroke:#C9972A}

  /* CTA BTN */
  .btn-dark{background:#1A1F2E;color:#fff;border:none;border-radius:9px;font-family:'DM Sans',sans-serif;font-weight:700;font-size:14px;cursor:pointer;padding:13px 28px;display:inline-flex;align-items:center;gap:8px;transition:background .15s;text-decoration:none}
  .btn-dark:hover{background:#252D48}

  /* FOOTER */
  footer{background:#1A1F2E}
  .soc-btn{width:34px;height:34px;border-radius:8px;border:1px solid rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;transition:background .15s;color:rgba(255,255,255,.4);text-decoration:none}
  .soc-btn:hover{background:rgba(255,255,255,.08);color:#fff}
  .soc-btn svg{width:14px;height:14px}

  ::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:#F4EFE6}::-webkit-scrollbar-thumb{background:#C9972A;border-radius:3px}
</style>
</head>
<body>

{{-- ANNOUNCE --}}
<div class="announce">
  <span class="left">WORLDWIDE EXPORT · FIFA-GRADE MANUFACTURING</span>
  <div class="right">
    <span>EN · USD</span>
    <span>+92 300 000 0000</span>
    <span>export@prospherefootball.com</span>
  </div>
</div>

{{-- NAV --}}
<header class="topbar">
  <div class="nav-inner">
    <a href="/" class="logo-wrap">
      <div class="logo-icon"><span>P</span></div>
      <div class="logo-text">
        <div class="t1">PROSPHERE <span class="g">FOOTBALL</span></div>
        <div class="t2">Global Custom Manufacturing</div>
      </div>
    </a>

    <nav class="nav-links hidden lg:flex">
      <a href="/"              class="nav-link">Home</a>
      <a href="/designer"    class="nav-link">Designer</a>
      <a href="/manufacturing" class="nav-link">Manufacturing</a>
      <a href="/oem"           class="nav-link">OEM</a>
      <a href="/industry-solutions" class="nav-link">Industries</a>
      <a href="/innovation"    class="nav-link">Innovation</a>
      <a href="/gallery"       class="nav-link">Gallery</a>
      <a href="/brand-story"   class="nav-link active">Brand</a>
      <a href="/partner" class="nav-link">Partner</a>
      <a href="/contact"       class="nav-link">Contact</a>
    </nav>

    <div class="nav-right">
      <a href="/contact" class="btn-req">
        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Request Quote
      </a>
      <button class="icon-btn" aria-label="Search">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      </button>
      <a href="{{ route('gallery.cart.index') }}" class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60" aria-label="Cart">
  <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
</a>
      <span class="cart-label">Cart</span>
    </div>
  </div>
</header>

{{-- ═══════════════════════════════════
  MAIN CONTENT
═══════════════════════════════════ --}}
<main>
  <div style="max-width:1280px;margin:0 auto;padding:64px 24px">

    {{-- HERO ROW: Text left, rotating ball right --}}
    <div style="display:grid;grid-template-columns:1fr auto;gap:64px;align-items:flex-start;margin-bottom:56px"
         class="lg:grid">

      {{-- LEFT: Text --}}
      <div>
        {{-- Eyebrow --}}
        <p class="eyebrow" style="margin-bottom:16px;">About Us</p>

        {{-- Main heading — same font size as screenshot --}}
        <h1 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
          Hand-stitched in Sialkot.
      <h1 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
          Designed by you.
        </h1>

        {{-- Story paragraphs --}}
        <p style="font-size:14px;color:#555;line-height:1.75;margin-bottom:20px;max-width:600px;">
          ProSphere was born in 1998 inside a small Sialkot workshop —
          the same city that hand-stitches roughly 70% of the world's
          footballs. We grew up around craftsmen who could pattern,
          stitch and finish a tournament-grade ball before lunch.
        </p>
        <p style="font-size:14px;color:#555;line-height:1.75;margin-bottom:20px;max-width:600px;">
          What we couldn't find was a brand that gave that craft directly to
          the people who use it: clubs, schools, parents, weekend players.
          So we built KickCraft — a digital storefront with a live 3D
          customizer, paired with a real workshop that still uses needles,
          thread and human hands.
        </p>
        <p style="font-size:14px;color:#555;line-height:1.75;margin-bottom:40px;max-width:600px;">
          Every ball ships with our 2-year quality guarantee and a story of
          the artisan who made it. We believe great football starts with a
          great ball, and a great ball is a tool that feels personal.
        </p>

        {{-- Our Promise --}}
        <h6 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
          Our promise
        </h6>
        <div style="margin-bottom:36px;">
          @foreach([
            'FIFA-quality materials on every ball, every order.',
            'Sublimation printing that won\'t fade after a season in the rain.',
            'Free digital design proof within 24 hours.',
            'A real human on WhatsApp when something goes wrong.',
          ] as $promise)
          <div class="promise-item">
            <span style="color:#555;font-size:14px;">• {{ $promise }}</span>
          </div>
          @endforeach
        </div>

        {{-- CTA Button --}}
        <a href="/customizer" class="btn-dark">
          Try the customizer
        </a>
      </div>

      {{-- RIGHT: 360° Rotating Ball --}}
      <div class="hidden lg:flex" style="align-items:flex-start;padding-top:60px">
        <div class="img-card">
          <div class="ball-stage" id="ball-stage">
            <div class="ball-3d" id="ball-3d">
              <img src="{{ asset('images/b05.jpg') }}"
                   alt="ProSphere Football"
                   id="ball-img"
                   onerror="this.onerror=null;this.style.display='none';document.getElementById('ball-fallback').style.display='flex'"/>
              <div id="ball-fallback"
                   style="display:none;width:100%;height:100%;align-items:center;justify-content:center;font-size:120px">
                ⚽
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>{{-- end grid --}}

    {{-- STATS ROW --}}
    <div style="display:flex;gap:16px;flex-wrap:wrap;margin-top:16px">
      @if($stats->count() > 0)
        @foreach($stats as $stat)
        <div class="stat-card">
          <div class="stat-icon">
            @switch($stat->icon)
              @case('briefcase')
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                @break
              @case('globe')
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                @break
              @case('users')
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                @break
              @case('award')
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="8" r="5" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.21 13.89L7 23l5-3 5 3-1.21-9.12"/></svg>
                @break
              @default
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/></svg>
            @endswitch
          </div>
          <p class="font-display" style="font-size:28px;font-weight:800;color:#1A1F2E;line-height:1;margin-bottom:6px;">
            {{ $stat->value }}
          </p>
          <p style="font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#999;">
            {{ $stat->label }}
          </p>
        </div>
        @endforeach
      @else
        {{-- Static fallback stats --}}
        @foreach([
          ['value'=>'12 yrs', 'label'=>'MANUFACTURING',     'icon'=>'briefcase'],
          ['value'=>'42',     'label'=>'COUNTRIES SHIPPED',  'icon'=>'globe'],
          ['value'=>'800+',   'label'=>'ACTIVE CLUBS',       'icon'=>'users'],
          ['value'=>'ISO 9001','label'=>'CERTIFIED',         'icon'=>'award'],
        ] as $s)
        <div class="stat-card">
          <div class="stat-icon">
            @if($s['icon']==='briefcase')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            @elseif($s['icon']==='globe')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
            @elseif($s['icon']==='users')
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            @else
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="8" r="5" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.21 13.89L7 23l5-3 5 3-1.21-9.12"/></svg>
            @endif
          </div>
          <p class="font-display" style="font-size:28px;font-weight:800;color:#1A1F2E;line-height:1;margin-bottom:6px;">{{ $s['value'] }}</p>
          <p style="font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#999;">{{ $s['label'] }}</p>
        </div>
        @endforeach
      @endif
    </div>

  </div>
</main>

{{-- ═══════════════════════════════════
  FOOTER
═══════════════════════════════════ --}}
<footer class="pt-14 pb-0" style="margin-top:80px">
  <div style="max-width:1280px;margin:0 auto;padding:0 24px">
    <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;padding-bottom:40px" class="lg:grid">

      {{-- Brand --}}
      <div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
          <div style="width:38px;height:38px;background:rgba(255,255,255,.1);border-radius:9px;display:flex;align-items:center;justify-content:center">
            <span style="color:#C9972A;font-family:'DM Sans',sans-serif;font-weight:900;font-size:17px">P</span>
          </div>
          <div>
            <span style="font-family:'DM Sans',sans-serif;font-weight:900;font-size:15px;color:#fff">PROSPHERE </span>
            <span style="font-family:'DM Sans',sans-serif;font-weight:900;font-size:15px;color:#C9972A">FOOTBALL</span>
          </div>
        </div>
        <p style="color:rgba(255,255,255,.4);font-size:13px;line-height:1.75;margin-bottom:20px;max-width:320px">
          We manufacture custom football solutions for clubs, academies, sports brands, distributors, and international buyers worldwide. OEM, private label and bulk production across 40+ countries.
        </p>
        <div style="display:flex;gap:8px">
          @foreach([
            ['Instagram','M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z'],
            ['Facebook','M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z'],
            ['LinkedIn','M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z'],
          ] as [$name,$path])
          <a href="#" class="soc-btn" aria-label="{{ $name }}">
            <svg fill="currentColor" viewBox="0 0 24 24"><path d="{{ $path }}"/></svg>
          </a>
          @endforeach
          <a href="#" class="soc-btn" aria-label="Website">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
          </a>
        </div>
      </div>

      {{-- Company --}}
      <div>
        <h4 style="font-family:'DM Sans',sans-serif;font-weight:800;color:#fff;font-size:11px;letter-spacing:.14em;text-transform:uppercase;margin-bottom:16px">COMPANY</h4>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:10px">
          @foreach([
  ['Brand Story', 'brand-story'],
  ['Manufacturing', 'manufacturing'],
  ['Innovation Lab', 'innovation'],
  ['Certifications', 'certifications'],
  ['Global Projects', 'global-projects'],
] as $item)
          <li><a href="/{{ $item[1] }}" style="color:rgba(255,255,255,.4);font-size:13px;text-decoration:none;transition:color .15s;font-weight:500" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.4)'">{{ $item[0] }}</a></li>
          @endforeach
        </ul>
      </div>

      {{-- Business --}}
      <div>
        <h4 style="font-family:'DM Sans',sans-serif;font-weight:800;color:#fff;font-size:11px;letter-spacing:.14em;text-transform:uppercase;margin-bottom:16px">BUSINESS</h4>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:10px">
          @foreach([
  ['Custom Designer','designer'],
  ['OEM & Private Label', 'oem'],
  ['Industry Solutions', 'industry-solutions'],
  ['Distributor Portal', 'distributors'],
  ['Compare Footballs', 'compare'],
] as $item)
<li><a href="/{{ $item[1] }}" class="text-white/40 hover:text-white text-sm transition-colors">{{ $item[0] }}</a></li>
@endforeach
        </ul>
      </div>

      {{-- Global Office --}}
      <div>
        <h4 style="font-family:'DM Sans',sans-serif;font-weight:800;color:#fff;font-size:11px;letter-spacing:.14em;text-transform:uppercase;margin-bottom:16px">Global Office</h4>
        <div style="display:flex;flex-direction:column;gap:12px">
          <div style="display:flex;align-items:flex-start;gap:8px">
            <svg style="width:16px;height:16px;color:#C9972A;stroke:#C9972A;flex-shrink:0;margin-top:2px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span style="color:rgba(255,255,255,.4);font-size:13px;line-height:1.6;font-weight:500">Prosphere Industrial Park,<br/>Sialkot, Pakistan</span>
          </div>
          <div style="display:flex;align-items:center;gap:8px">
            <svg style="width:16px;height:16px;color:#C9972A;stroke:#C9972A;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <a href="tel:+923000000000" style="color:rgba(255,255,255,.4);font-size:13px;text-decoration:none;font-weight:500">+92 300 000 0000</a>
          </div>
          <div style="display:flex;align-items:center;gap:8px">
            <svg style="width:16px;height:16px;color:#C9972A;stroke:#C9972A;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <a href="mailto:export@prospherefootball.com" style="color:rgba(255,255,255,.4);font-size:13px;text-decoration:none;font-weight:500">export@prospherefootball.com</a>
          </div>
        </div>
      </div>
    </div>

    {{-- Footer bottom --}}
    <div style="border-top:1px solid rgba(255,255,255,.08);padding:16px 0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
      <p style="color:rgba(255,255,255,.3);font-size:12px;font-weight:500">© {{ date('Y') }} Prosphere Football. All rights reserved.</p>
      <p style="color:rgba(255,255,255,.3);font-size:12px;font-weight:500">Crafted in Sialkot · Trusted Worldwide</p>
    </div>
  </div>
</footer>

{{-- ═══════════════════════════════════
  360° DRAG ROTATION JAVASCRIPT
═══════════════════════════════════ --}}
<script>
const stage  = document.getElementById('ball-stage');
const ball   = document.getElementById('ball-3d');
let isDragging = false, startX = 0, startY = 0;
let rotY = 0, rotX = 6;

// Pause auto-spin on drag, resume after
stage.addEventListener('mousedown', e => {
  isDragging = true;
  startX = e.clientX;
  startY = e.clientY;
  ball.classList.add('dragging');
  // Capture current rotation from CSS animation
  const matrix = new WebKitCSSMatrix(window.getComputedStyle(ball).transform);
  rotY = Math.atan2(matrix.m13, matrix.m33) * (180 / Math.PI);
  rotX = Math.atan2(-matrix.m23, Math.sqrt(matrix.m21 ** 2 + matrix.m22 ** 2)) * (180 / Math.PI);
  ball.style.transform = `rotateY(${rotY}deg) rotateX(${rotX}deg)`;
  e.preventDefault();
});

stage.addEventListener('touchstart', e => {
  isDragging = true;
  startX = e.touches[0].clientX;
  startY = e.touches[0].clientY;
  ball.classList.add('dragging');
  e.preventDefault();
}, { passive: false });

window.addEventListener('mousemove', e => {
  if (!isDragging) return;
  const dx = e.clientX - startX;
  const dy = e.clientY - startY;
  startX = e.clientX;
  startY = e.clientY;
  rotY += dx * 0.65;
  rotX -= dy * 0.35;
  rotX = Math.max(-30, Math.min(30, rotX));
  ball.style.transform = `rotateY(${rotY}deg) rotateX(${rotX}deg)`;
});

window.addEventListener('touchmove', e => {
  if (!isDragging) return;
  const dx = e.touches[0].clientX - startX;
  const dy = e.touches[0].clientY - startY;
  startX = e.touches[0].clientX;
  startY = e.touches[0].clientY;
  rotY += dx * 0.65;
  rotX -= dy * 0.35;
  rotX = Math.max(-30, Math.min(30, rotX));
  ball.style.transform = `rotateY(${rotY}deg) rotateX(${rotX}deg)`;
}, { passive: true });

window.addEventListener('mouseup', () => {
  if (!isDragging) return;
  isDragging = false;
  // Resume auto-spin after 2s of no drag
  clearTimeout(window._resumeAnim);
  window._resumeAnim = setTimeout(() => {
    ball.style.transform = '';
    ball.classList.remove('dragging');
  }, 2000);
});

window.addEventListener('touchend', () => {
  if (!isDragging) return;
  isDragging = false;
  clearTimeout(window._resumeAnim);
  window._resumeAnim = setTimeout(() => {
    ball.style.transform = '';
    ball.classList.remove('dragging');
  }, 2000);
});

// Scroll reveal for stat cards
const obs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.style.opacity = '1';
      e.target.style.transform = 'translateY(0)';
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll('.stat-card').forEach((el, i) => {
  el.style.opacity = '0';
  el.style.transform = 'translateY(16px)';
  el.style.transition = `opacity .5s ease ${i * 0.1}s, transform .5s ease ${i * 0.1}s`;
  obs.observe(el);
});
</script>
</body>
</html>
