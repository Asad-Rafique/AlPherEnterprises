<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Global Projects — Legacy Leather</title>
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
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{background:#F4EFE6;font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased;color:#1A1F2E}
  .font-display{font-family:'DM Sans',sans-serif}

  /* ANNOUNCE */
  .announce{background:#1A1F2E;color:rgba(255,255,255,.55);font-size:11px;letter-spacing:.05em;padding:6px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:6px}
  .announce .left{font-weight:700}
  .announce .right{display:flex;align-items:center;gap:20px;font-size:11px}

  /* NAV */
  .topbar{background:#F4EFE6;border-bottom:1px solid rgba(0,0,0,.08);position:sticky;top:0;z-index:200}
  .nav-inner{max-width:1280px;margin:0 auto;padding:0 24px;display:flex;align-items:center;justify-content:space-between;height:64px;gap:12px}
  .logo-wrap{display:flex;align-items:center;gap:10px;text-decoration:none;flex-shrink:0}
  .logo-icon{width:40px;height:40px;background:#1A1F2E;border-radius:10px;display:flex;align-items:center;justify-content:center}
  .logo-icon span{color:#C9972A;font-family:'DM Sans',sans-serif;font-weight:900;font-size:18px;line-height:1}
  .logo-text .t1{font-family:'DM Sans',sans-serif;font-weight:900;font-size:16px;color:#1A1F2E;line-height:1.2}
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
  .cart-badge-nav{position:absolute;top:-4px;right:-4px;width:17px;height:17px;background:#C9972A;border-radius:50%;color:#fff;font-size:9px;font-weight:800;display:flex;align-items:center;justify-content:center;font-family:'DM Sans',sans-serif}

  /* EYEBROW */
  .eyebrow{font-size:11px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:#C9972A}

  /* ── WORLD MAP ────────────────────────────────────── */
  .map-container{
    background:#fff;
    border-radius:16px;
    overflow:hidden;
    border:1px solid rgba(0,0,0,.07);
    box-shadow:0 4px 24px rgba(0,0,0,.06);
    position:relative;
    padding:32px;
  }
  .map-svg-wrap{position:relative;width:100%}
  .map-svg-wrap svg{width:100%;height:auto;display:block}

  /* Country dots on map */
  .map-dot{
    position:absolute;
    width:10px;height:10px;
    border-radius:50%;
    background:#22c55e;
    border:2px solid #fff;
    cursor:pointer;
    transition:transform .2s,box-shadow .2s;
    z-index:10;
    transform:translate(-50%,-50%);
  }
  .map-dot::before{
    content:'';
    position:absolute;
    inset:-4px;
    border-radius:50%;
    background:rgba(34,197,94,.25);
    animation:dotPulse 2s ease-in-out infinite;
  }
  @keyframes dotPulse{0%,100%{transform:scale(1);opacity:.5}50%{transform:scale(1.6);opacity:0}}
  .map-dot:hover{transform:translate(-50%,-50%) scale(1.4);box-shadow:0 0 0 4px rgba(34,197,94,.3)}

  /* Tooltip */
  .map-tooltip{
    position:absolute;
    background:#1A1F2E;
    color:#fff;
    font-size:12px;
    font-weight:600;
    font-family:'DM Sans',sans-serif;
    padding:6px 12px;
    border-radius:8px;
    white-space:nowrap;
    pointer-events:none;
    z-index:100;
    opacity:0;
    transform:translateY(4px);
    transition:opacity .2s,transform .2s;
    box-shadow:0 4px 14px rgba(0,0,0,.2);
  }
  .map-tooltip::after{
    content:'';
    position:absolute;
    bottom:-4px;left:50%;
    transform:translateX(-50%);
    width:8px;height:8px;
    background:#1A1F2E;
    clip-path:polygon(0 0,100% 0,50% 100%);
  }
  .map-tooltip.visible{opacity:1;transform:translateY(-2px)}

  /* Map legend */
  .map-legend{display:flex;align-items:center;gap:16px;margin-top:12px}
  .legend-item{display:flex;align-items:center;gap:6px;font-size:11px;color:#999;font-weight:500}
  .legend-dot{width:8px;height:8px;border-radius:50%}

  /* Pakistan factory pin */
  .factory-pin{
    position:absolute;
    background:#C9972A;
    border-radius:50%;
    width:12px;height:12px;
    border:2px solid #fff;
    box-shadow:0 0 0 3px rgba(201,151,42,.3);
    transform:translate(-50%,-50%);
    z-index:10;
    cursor:pointer;
  }
  .factory-pin::before{
    content:'';
    position:absolute;
    inset:-4px;border-radius:50%;
    background:rgba(201,151,42,.2);
    animation:dotPulse 2s ease-in-out infinite;
  }

  /* ── PROJECT CARDS ─────────────────────────────────── */
  .project-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
  .proj-card{background:#fff;border-radius:14px;overflow:hidden;border:1px solid rgba(0,0,0,.06);transition:box-shadow .2s,transform .2s;cursor:pointer;text-decoration:none;display:block}
  .proj-card:hover{box-shadow:0 8px 28px rgba(0,0,0,.1);transform:translateY(-3px)}
  .proj-card:hover .proj-img{transform:scale(1.05)}

  /* LEGACY LEATHER ribbon */
  .card-ribbon{position:absolute;top:0;left:0;width:70px;height:70px;overflow:hidden;pointer-events:none}
  .card-ribbon::before{content:'LEGACY';position:absolute;top:14px;left:-20px;width:88px;text-align:center;background:linear-gradient(135deg,#C9972A,#E0AC30);color:#fff;font-size:7px;font-weight:800;letter-spacing:.1em;padding:4px 0;transform:rotate(-45deg);transform-origin:center}

  .proj-img-wrap{position:relative;overflow:hidden;height:180px;background:#F8F4EE}
  .proj-img{width:100%;height:100%;object-fit:contain;padding:20px;transition:transform .35s ease;display:block}
  .proj-info{padding:14px}
  .proj-country{display:flex;align-items:center;gap:5px;font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#999;margin-bottom:5px}
  .proj-country .flag{font-size:12px}
  .proj-name{font-family:'DM Sans',sans-serif;font-size:14px;font-weight:700;color:#1A1F2E;margin-bottom:3px;line-height:1.3}
  .proj-type{font-size:12px;color:#aaa;font-weight:400;margin-bottom:8px}
  .proj-balls{font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#C9972A}

  /* SOCIAL */
  .soc-btn{width:32px;height:32px;border-radius:7px;border:1px solid rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;transition:background .15s;color:rgba(255,255,255,.4);text-decoration:none}
  .soc-btn:hover{background:rgba(255,255,255,.08);color:#fff}
  .soc-btn svg{width:13px;height:13px}

  footer{background:#1A1F2E}
  ::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:#F4EFE6}::-webkit-scrollbar-thumb{background:#C9972A;border-radius:3px}

  @media(max-width:900px){
    .project-grid{grid-template-columns:repeat(2,1fr)}
  }
  @media(max-width:560px){
    .project-grid{grid-template-columns:1fr}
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
  <span class="left">WORLDWIDE EXPORT · PREMIUM LEATHER CRAFTSMANSHIP</span>
  <div class="right">
    <span>EN · USD</span>
    <span>+92 300 000 0000</span>
    <span>export@legacyleather.com</span>
  </div>
</div>

{{-- NAV --}}
<header class="topbar">
  <div class="nav-inner">
    <a href="/" class="logo-wrap">
      <div class="logo-icon"><span>L</span></div>
      <div class="logo-text">
        <div class="t1">LEGACY <span class="g">LEATHER</span></div>
        <div class="t2">Global Custom Manufacturing</div>
      </div>
    </a>
    <nav class="nav-links hidden lg:flex">
      <a href="/"              class="nav-link">Home</a>
      <a href="/inspiration"    class="nav-link">Inspiration</a>
      <a href="/manufacturing" class="nav-link">Manufacturing</a>
      <a href="/oem"           class="nav-link">OEM</a>
      <a href="/industry-solutions" class="nav-link">Industries</a>
      <a href="/innovation"    class="nav-link">Innovation</a>
      <a href="/gallery"       class="nav-link">Gallery</a>
      <a href="/brand-story"   class="nav-link">Brand</a>
      <a href="/partner"       class="nav-link">Partner</a>
      <a href="/contact"       class="nav-link">Contact</a>
    </nav>
    <div class="nav-right">
      <a href="/contact" class="btn-req">
        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Request Quote
      </a>
    {{-- Cart — empty, no badge --}}
    <a href="{{ route('gallery.cart.index') }}" class="relative text-gray-400 hover:text-gray-600 flex items-center justify-center w-8 h-8">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
    </a>
</div>
      <span style="font-size:13px;font-weight:600;color:#1A1F2E;font-family:'DM Sans',sans-serif;">Cart</span>
    </div>
  </div>
</header>

{{-- MAIN --}}
<main style="max-width:1280px;margin:0 auto;padding:56px 24px 80px">

  {{-- PAGE HEADER --}}
  <div style="margin-bottom:40px">
    <p class="eyebrow" style="margin-bottom:12px">Global Projects</p>
    <h1 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
      Real jackets.
    </h1>
    <h1 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
      Real brands, worldwide.
    </h1>
    <p style="font-size:13px;color:#888;max-width:480px;line-height:1.7;font-weight:400">
      A snapshot of recent international projects — every product shipped, every
      client real, every relationship long-term.
    </p>
  </div>

  {{-- ── WORLD MAP ─────────────────────────────────── --}}
  <div style="margin-bottom:40px">
    <div class="map-container">

      {{-- SVG World Map (simplified continents matching screenshot style) --}}
      <div class="map-svg-wrap" id="map-wrap" style="position:relative">

        {{-- World map SVG — dark navy continents on light background --}}
        <svg viewBox="0 0 960 500" xmlns="http://www.w3.org/2000/svg"
             style="width:100%;height:auto;display:block">
          <rect width="960" height="500" fill="#EEF2F7"/>

          {{-- North America --}}
          <path d="M60,80 L180,70 L220,100 L240,140 L220,180 L200,200 L180,220 L160,250 L140,260 L120,240 L80,220 L60,200 L40,160 L50,120 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- Central America --}}
          <path d="M160,250 L180,245 L190,265 L175,280 L160,275 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- South America --}}
          <path d="M170,290 L210,280 L240,300 L250,350 L240,400 L220,440 L195,450 L175,420 L165,380 L155,340 L160,310 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- Europe --}}
          <path d="M390,80 L430,75 L450,85 L460,100 L455,120 L440,130 L430,125 L420,135 L405,130 L395,120 L385,105 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- UK --}}
          <path d="M370,75 L382,70 L388,82 L380,90 L368,85 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- Africa --}}
          <path d="M400,145 L445,135 L465,150 L475,200 L470,260 L455,310 L430,340 L405,335 L385,290 L380,240 L385,190 L390,160 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- Russia / North Asia --}}
          <path d="M460,60 L600,50 L680,65 L720,80 L700,110 L640,120 L580,115 L520,110 L480,100 L460,85 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- Middle East --}}
          <path d="M480,130 L520,125 L540,140 L535,165 L515,170 L490,160 L478,148 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- South Asia --}}
          <path d="M540,145 L580,138 L600,155 L605,185 L590,200 L565,195 L545,175 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- Pakistan (highlighted) --}}
          <path d="M518,135 L538,130 L545,148 L538,165 L520,163 L510,150 Z"
                fill="#C9972A" opacity="0.9"/>
          {{-- Southeast Asia --}}
          <path d="M640,155 L680,145 L700,165 L695,195 L670,205 L645,190 L635,170 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- East Asia / China --}}
          <path d="M620,90 L700,80 L740,95 L755,130 L740,160 L700,165 L660,155 L630,140 L620,115 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- Japan --}}
          <path d="M760,100 L775,95 L782,108 L775,120 L762,118 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- Australia --}}
          <path d="M700,310 L780,295 L820,315 L835,360 L820,400 L780,415 L740,405 L710,375 L695,340 Z"
                fill="#1A1F2E" opacity="0.85"/>
          {{-- New Zealand --}}
          <path d="M850,380 L865,370 L872,385 L860,398 L848,390 Z"
                fill="#1A1F2E" opacity="0.85"/>
        </svg>

        {{-- Pakistan label --}}
        <div style="position:absolute;top:28.5%;left:55.5%;transform:translate(-50%,-50%);font-family:'DM Sans',sans-serif;font-size:11px;font-weight:700;color:#fff;pointer-events:none;text-shadow:0 1px 3px rgba(0,0,0,.4);white-space:nowrap">
          Pakistan
        </div>

        {{-- FACTORY DOT — Pakistan (Sialkot) --}}
        <div class="factory-pin" id="factory-pin"
             style="top:29.5%;left:54.8%"
             data-name="🏭 Sialkot Factory, Pakistan"
             onmouseenter="showTip(this)" onmouseleave="hideTip()">
        </div>

        {{-- SHIPPING DESTINATION DOTS --}}
        {{-- United Kingdom --}}
        <div class="map-dot" style="top:17%;left:37.5%"
             data-name="🇬🇧 United Kingdom"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- Germany --}}
        <div class="map-dot" style="top:18%;left:42%"
             data-name="🇩🇪 Germany"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- France --}}
        <div class="map-dot" style="top:19.5%;left:40%"
             data-name="🇫🇷 France"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- Netherlands --}}
        <div class="map-dot" style="top:16.5%;left:41%"
             data-name="🇳🇱 Netherlands"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- United States --}}
        <div class="map-dot" style="top:22%;left:15%"
             data-name="🇺🇸 United States"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- Canada --}}
        <div class="map-dot" style="top:16%;left:14%"
             data-name="🇨🇦 Canada"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- Brazil --}}
        <div class="map-dot" style="top:58%;left:23%"
             data-name="🇧🇷 Brazil"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- UAE --}}
        <div class="map-dot" style="top:33%;left:53%"
             data-name="🇦🇪 UAE"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- Saudi Arabia --}}
        <div class="map-dot" style="top:35%;left:51%"
             data-name="🇸🇦 Saudi Arabia"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- Japan --}}
        <div class="map-dot" style="top:22%;left:79.5%"
             data-name="🇯🇵 Japan"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- Australia --}}
        <div class="map-dot" style="top:72%;left:76%"
             data-name="🇦🇺 Australia"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- South Africa --}}
        <div class="map-dot" style="top:68%;left:44%"
             data-name="🇿🇦 South Africa"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- Spain --}}
        <div class="map-dot" style="top:21%;left:38.5%"
             data-name="🇪🇸 Spain"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- Italy --}}
        <div class="map-dot" style="top:22%;left:43%"
             data-name="🇮🇹 Italy"
             onmouseenter="showTip(this)" onmouseleave="hideTip()"></div>

        {{-- Floating Tooltip --}}
        <div class="map-tooltip" id="map-tooltip"></div>
      </div>

      {{-- Legend --}}
      <div class="map-legend" style="padding-top:12px;border-top:1px solid rgba(0,0,0,.06)">
        <div class="legend-item">
          <div class="legend-dot" style="background:#C9972A;width:10px;height:10px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 0 2px rgba(201,151,42,.3)"></div>
          <span>Factory (Sialkot, Pakistan)</span>
        </div>
        <div class="legend-item">
          <div class="legend-dot" style="background:#22c55e;width:10px;height:10px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 0 2px rgba(34,197,94,.3)"></div>
          <span>Shipping destinations</span>
        </div>
      </div>

    </div>
  </div>

  {{-- ── PROJECT CARDS GRID ─────────────────────────── --}}
  <div class="project-grid">
    @foreach($projects as $proj)
    <a href="#" class="proj-card">
      <div class="proj-img-wrap" style="position:relative">
        {{-- LEGACY LEATHER ribbon --}}
        <div class="card-ribbon"></div>

        <img src="{{ asset('images/' . $proj->image) }}"
             alt="{{ $proj->client_name }}"
             class="proj-img"
             loading="lazy"
             onerror="this.onerror=null;this.style.display='none';this.parentElement.style.background='linear-gradient(135deg,#1A1F2E,#252D48)';this.parentElement.innerHTML+='<div style=\'position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:48px\'>🧥</div>'"/>
      </div>
      <div class="proj-info">
        <div class="proj-country">
          <span class="flag">{{ $proj->flag_emoji }}</span>
          <span>{{ strtoupper($proj->country) }}</span>
        </div>
        <div class="proj-name">{{ $proj->client_name }}</div>
        <div class="proj-type">{{ $proj->project_type }}</div>
        <div class="proj-balls">{{ $proj->balls_count }}</div>
      </div>
    </a>
    @endforeach

    {{-- Fallback if empty --}}
    @if($projects->isEmpty())
    <div style="grid-column:1/-1;text-align:center;padding:80px 20px;background:#fff;border-radius:14px;border:1px solid rgba(0,0,0,.06)">
      <div style="font-size:48px;margin-bottom:12px">🧥</div>
      <p style="color:#aaa;font-size:14px">No projects found. Run <code style="background:#f0f0f0;padding:2px 6px;border-radius:4px">php artisan db:seed</code></p>
    </div>
    @endif
  </div>

</main>

{{-- FOOTER --}}
<footer class="pt-14 pb-0">
  <div style="max-width:1280px;margin:0 auto;padding:0 24px">
    <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;padding-bottom:40px">

      <div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
          <div style="width:38px;height:38px;background:rgba(255,255,255,.1);border-radius:9px;display:flex;align-items:center;justify-content:center">
            <span style="color:#C9972A;font-family:'DM Sans',sans-serif;font-weight:900;font-size:17px">L</span>
          </div>
          <div>
            <span style="font-family:'DM Sans',sans-serif;font-weight:900;font-size:15px;color:#fff">LEGACY </span>
            <span style="font-family:'DM Sans',sans-serif;font-weight:900;font-size:15px;color:#C9972A">LEATHER</span>
          </div>
        </div>
        <p style="color:rgba(255,255,255,.4);font-size:13px;line-height:1.75;margin-bottom:20px;max-width:320px">
          We manufacture custom leather jacket solutions for retailers, boutiques, fashion brands, distributors, and international buyers worldwide. OEM, private label and bulk production across 40+ countries.
        </p>
        <div style="display:flex;gap:8px">
          @foreach([
            ['ig','M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z'],
            ['fb','M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z'],
            ['li','M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z'],
          ] as [$name,$path])
          <a href="#" class="soc-btn" aria-label="{{ $name }}">
            <svg fill="currentColor" viewBox="0 0 24 24"><path d="{{ $path }}"/></svg>
          </a>
          @endforeach
          <a href="#" class="soc-btn">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
          </a>
        </div>
      </div>

      <div>
        <h4 style="font-family:'DM Sans',sans-serif;font-weight:800;color:#fff;font-size:11px;letter-spacing:.14em;text-transform:uppercase;margin-bottom:16px">Company</h4>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:10px">
          @foreach([
  ['Brand Story', 'brand-story'],
  ['Manufacturing', 'manufacturing'],
  ['Innovation Lab', 'innovation-lab'],
  ['Certifications', 'certifications'],
  ['Global Projects', 'global-projects'],
] as $item)
          <li><a href="/{{ $item[1] }}" style="color:rgba(255,255,255,.4);font-size:13px;text-decoration:none;font-weight:500">{{ $item[0] }}</a></li>
          @endforeach
        </ul>
      </div>

      <div>
        <h4 style="font-family:'DM Sans',sans-serif;font-weight:800;color:#fff;font-size:11px;letter-spacing:.14em;text-transform:uppercase;margin-bottom:16px">Business</h4>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:10px">
          @foreach([
  ['Inspiration','inspiration'],
  ['OEM & Private Label', 'oem'],
  ['Industry Solutions', 'industries'],
  ['Distributor Portal', 'distributors'],
  ['Compare Jackets', 'compare'],
] as $item)
<li><a href="/{{ $item[1] }}" class="text-white/40 hover:text-white text-sm transition-colors">{{ $item[0] }}</a></li>
@endforeach
        </ul>
      </div>

      <div>
        <h4 style="font-family:'DM Sans',sans-serif;font-weight:800;color:#fff;font-size:11px;letter-spacing:.14em;text-transform:uppercase;margin-bottom:16px">Global Office</h4>
        <div style="display:flex;flex-direction:column;gap:12px">
          <div style="display:flex;align-items:flex-start;gap:8px">
            <svg style="width:16px;height:16px;color:#C9972A;stroke:#C9972A;flex-shrink:0;margin-top:2px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span style="color:rgba(255,255,255,.4);font-size:13px;line-height:1.6;font-weight:500">Legacy Leather Industrial Park,<br/>Sialkot, Pakistan</span>
          </div>
          <div style="display:flex;align-items:center;gap:8px">
            <svg style="width:16px;height:16px;color:#C9972A;stroke:#C9972A;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <a href="tel:+923000000000" style="color:rgba(255,255,255,.4);font-size:13px;text-decoration:none;font-weight:500">+92 300 000 0000</a>
          </div>
          <div style="display:flex;align-items:center;gap:8px">
            <svg style="width:16px;height:16px;color:#C9972A;stroke:#C9972A;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <a href="mailto:export@legacyleather.com" style="color:rgba(255,255,255,.4);font-size:13px;text-decoration:none;font-weight:500">export@legacyleather.com</a>
          </div>
        </div>
      </div>
    </div>

    <div style="border-top:1px solid rgba(255,255,255,.08);padding:16px 0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
      <p style="color:rgba(255,255,255,.3);font-size:12px;font-weight:500">© {{ date('Y') }} Legacy Leather. All rights reserved.</p>
      <p style="color:rgba(255,255,255,.3);font-size:12px;font-weight:500">Crafted in Sialkot · Trusted Worldwide</p>
    </div>
  </div>
</footer>

<script>
// ── MAP TOOLTIP ──────────────────────────────────────
const tooltip = document.getElementById('map-tooltip');
const mapWrap  = document.getElementById('map-wrap');

function showTip(el) {
  const name = el.dataset.name;
  tooltip.textContent = name;
  tooltip.classList.add('visible');

  // Position relative to map wrap
  const wrapRect = mapWrap.getBoundingClientRect();
  const dotRect  = el.getBoundingClientRect();

  let left = dotRect.left - wrapRect.left + dotRect.width / 2;
  let top  = dotRect.top  - wrapRect.top  - 42;

  // Keep tooltip inside map
  const tipW = 160;
  if (left - tipW/2 < 4)            left = tipW/2 + 4;
  if (left + tipW/2 > wrapRect.width - 4) left = wrapRect.width - tipW/2 - 4;

  tooltip.style.left = left + 'px';
  tooltip.style.top  = top  + 'px';
  tooltip.style.transform = 'translateX(-50%) translateY(-2px)';
}

function hideTip() {
  tooltip.classList.remove('visible');
}

// ── SCROLL REVEAL for project cards ─────────────────
const obs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.style.opacity = '1';
      e.target.style.transform = 'translateY(0)';
    }
  });
}, { threshold: 0.08 });

document.querySelectorAll('.proj-card').forEach((el, i) => {
  el.style.opacity    = '0';
  el.style.transform  = 'translateY(20px)';
  el.style.transition = `opacity .5s ease ${i * 0.07}s, transform .5s ease ${i * 0.07}s`;
  obs.observe(el);
});
</script>
</body>
</html>