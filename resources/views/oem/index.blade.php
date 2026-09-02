<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>OEM & Private Label — Legacy Leather</title>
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
          display: ['Inter', 'system-ui', 'sans-serif']
        },
      }
    }
  }
</script>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{background:#F4F1EA;font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased;color:#1B2035}
  .font-display{font-family:'DM Sans',sans-serif}

  /* ANNOUNCE */
  .announce{background:#1B2035;color:rgba(255,255,255,.55);font-size:11px;letter-spacing:.05em;text-align:center;padding:6px 16px;display:flex;align-items:center;justify-content:center;gap:24px;flex-wrap:wrap}
  .announce a{color:#C9972A;text-decoration:none}

  /* NAV */
  .topbar{background:#fff;border-bottom:1px solid rgba(0,0,0,.07);position:sticky;top:0;z-index:200}
  .nav-link{font-size:13px;font-weight:500;color:#444;text-decoration:none;transition:color .15s;padding:2px 0;border-bottom:2px solid transparent}
  .nav-link:hover{color:#C9972A}
  .nav-link.active{color:#C9972A;border-bottom-color:#C9972A}
  .nav-dropdown{position:relative}
  .nav-dropdown:hover .drop-menu{display:block}
  .drop-menu{display:none;position:absolute;top:100%;left:0;background:#fff;border:1px solid rgba(0,0,0,.08);border-radius:10px;padding:8px;min-width:180px;box-shadow:0 8px 32px rgba(0,0,0,.1);z-index:300}
  .drop-item{display:block;padding:8px 12px;font-size:12px;font-weight:500;color:#444;text-decoration:none;border-radius:6px;transition:background .15s}
  .drop-item:hover{background:#F4F1EA;color:#C9972A}

  /* BUTTONS */
  .btn-navy{background:#1B2035;color:#fff;border:none;border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:700;letter-spacing:.03em;cursor:pointer;transition:background .15s;text-decoration:none;display:inline-flex;align-items:center;gap:7px}
  .btn-navy:hover{background:#252D48}
  .btn-gold{background:linear-gradient(135deg,#C9972A,#E0AD3A);color:#fff;border:none;border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:700;letter-spacing:.02em;cursor:pointer;transition:filter .15s;text-decoration:none;display:inline-flex;align-items:center;gap:7px}
  .btn-gold:hover{filter:brightness(1.08)}
  .btn-outline{background:transparent;color:#1B2035;border:1.5px solid rgba(0,0,0,.15);border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:600;cursor:pointer;transition:all .15s;text-decoration:none;display:inline-flex;align-items:center;gap:7px}
  .btn-outline:hover{border-color:#C9972A;color:#C9972A}
  .btn-outline-white{background:transparent;color:#fff;border:1.5px solid rgba(255,255,255,.25);border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:600;cursor:pointer;transition:all .15s;text-decoration:none;display:inline-flex;align-items:center;gap:7px}
  .btn-outline-white:hover{border-color:#fff;background:rgba(255,255,255,.06)}

  /* CARDS */
  .service-card{background:#fff;border:1px solid rgba(0,0,0,.07);border-radius:14px;padding:24px;transition:box-shadow .2s,transform .2s}
  .service-card:hover{box-shadow:0 6px 24px rgba(0,0,0,.1);transform:translateY(-2px)}
  .service-icon{width:44px;height:44px;border-radius:12px;background:#FDF3DC;display:flex;align-items:center;justify-content:center;font-size:20px;margin-bottom:16px}

  /* SPECS TABLE */
  .spec-row{display:grid;grid-template-columns:220px 1fr;border-bottom:1px solid rgba(0,0,0,.07);padding:14px 20px;align-items:center}
  .spec-row:last-child{border-bottom:none}
  .spec-label{font-size:11px;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:#999}
  .spec-value{font-size:14px;font-weight:500;color:#1B2035}

  /* PROCESS STEPS */
  .process-step{display:flex;gap:20px;align-items:flex-start}
  .step-num{width:40px;height:40px;border-radius:10px;background:#1B2035;color:#C9972A;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0}

  /* DARK CTA SECTION */
  .dark-cta{background:linear-gradient(135deg,#1B2035 60%,#252D48);border-radius:20px;padding:40px 36px;position:relative;overflow:hidden}
  .dark-cta::before{content:'';position:absolute;top:-60px;right:-60px;width:200px;height:200px;border-radius:50%;background:rgba(201,151,42,.08);pointer-events:none}
  .dark-cta::after{content:'';position:absolute;bottom:-40px;left:-40px;width:150px;height:150px;border-radius:50%;background:rgba(201,151,42,.05);pointer-events:none}

  /* BENEFIT ITEM */
  .benefit-item{display:flex;align-items:flex-start;gap:12px}
  .benefit-dot{width:20px;height:20px;border-radius:50%;background:rgba(201,151,42,.15);flex-shrink:0;display:flex;align-items:center;justify-content:center;margin-top:2px}
  .benefit-dot svg{width:10px;height:10px;color:#C9972A;stroke:#C9972A}

  /* FORM */
  .form-input{background:#fff;border:1.5px solid rgba(0,0,0,.1);border-radius:10px;padding:11px 14px;font-size:13px;font-family:'Inter',sans-serif;width:100%;outline:none;transition:border-color .2s,box-shadow .2s;color:#1B2035}
  .form-input:focus{border-color:#C9972A;box-shadow:0 0 0 3px rgba(201,151,42,.1)}
  .form-label{font-size:11px;font-weight:700;letter-spacing:.09em;text-transform:uppercase;color:#888;display:block;margin-bottom:6px}
  .form-select{appearance:none;background:#fff url("data:image/svg+xml;charset=utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><path fill='%23888' d='M8 10L4 6h8z'/></svg>") no-repeat right 12px center;background-size:12px}

  /* MODAL */
  .modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.5);backdrop-filter:blur(6px);z-index:999;display:flex;align-items:center;justify-content:center;padding:16px;opacity:0;pointer-events:none;transition:opacity .25s}
  .modal-bg.open{opacity:1;pointer-events:all}
  .modal-card{background:#fff;border-radius:20px;width:100%;max-width:600px;max-height:90vh;overflow-y:auto;padding:36px;transform:translateY(16px);transition:transform .25s}
  .modal-bg.open .modal-card{transform:translateY(0)}

  /* TOAST */
  .toast{position:fixed;bottom:24px;right:24px;z-index:9999;background:#1B2035;color:#fff;padding:14px 20px;border-radius:12px;font-size:13px;font-weight:500;transform:translateY(60px);opacity:0;transition:all .3s;max-width:340px;border-left:3px solid #C9972A}
  .toast.show{transform:translateY(0);opacity:1}

  /* CASE STUDY CARD */
  .cs-card{background:#fff;border:1px solid rgba(0,0,0,.07);border-radius:14px;overflow:hidden;transition:box-shadow .2s}
  .cs-card:hover{box-shadow:0 8px 28px rgba(0,0,0,.1)}

  /* EYEBROW */
  .eyebrow{font-size:10.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#C9972A}

  /* SECTION */
  section{padding:72px 0}

  /* footer */
  footer{background:#1B2035}

  ::-webkit-scrollbar{width:5px}
  ::-webkit-scrollbar-track{background:#F4F1EA}
  ::-webkit-scrollbar-thumb{background:#d1c9b8;border-radius:3px}

  @media(max-width:768px){
    .spec-row{grid-template-columns:1fr;gap:4px}
    .spec-label{margin-bottom:2px}
  }
  /*header shine css
  h1, h2, h3, .font-display{ 
  font-weight: 900 !important; 
  letter-spacing: -0.02em;
  -webkit-text-stroke: 0.4px currentColor;
}*/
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
        <span class="font-display font-extrabold text-navy text-[15px]">Legacy</span>
        <span class="text-gold font-display font-bold text-[15px]"> Leather</span>
      </div>
    </a>

    {{-- Nav --}}
    <nav class="hidden lg:flex items-center gap-5">
      <a href="/"           class="nav-link">Home</a>
      <a href="/inspiration" class="nav-link">Inspiration</a>
      <a href="/manufacturing" class="nav-link">Manufacturing</a>
      <a href="/oem" class="nav-link">OEM</a>
      <a href="/industry-solutions" class="nav-link">Industries</a>
      <a href="/innovation" class="nav-link">Innovation</a>
      <a href="/gallery" class="nav-link">Gallery</a>
      <a href="/brand-story" class="nav-link">Brand</a>
      <a href="/partner" class="nav-link">Partner</a>
      <a href="/contact" class="nav-link">Contact</a>
      <div class="nav-dropdown">
        <button class="nav-link active flex items-center gap-1">OEM &amp; Private Label
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div class="drop-menu">
          <a href="/oem"                class="drop-item">OEM Overview</a>
          <a href="/oem#services"       class="drop-item">Our Services</a>
          <a href="/oem#process"        class="drop-item">Production Process</a>
          <a href="/oem#case-studies"   class="drop-item">Case Studies</a>
        </div>
      </div>
    </nav>

    {{-- Right --}}
    <div class="flex items-center gap-2 shrink-0">
      <a href="/inspiration" class="btn-gold px-4 py-2 text-xs uppercase tracking-wider">
        ✦ INSPIRED CRAFT
      </a>
      <a href="{{ route('gallery.cart.index') }}" class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60 relative">
  <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
</a>
    </div>
  </div>
</header>

{{-- ════════════════════════════════════════════
  HERO
════════════════════════════════════════════ --}}
<section style="padding:80px 0 64px" class="bg-cream">
  <div class="max-w-7xl mx-auto px-5">
    <div class="max-w-2xl">
      <div class="eyebrow mb-4">OEM &amp; Private Label</div>
      <h1 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
        Your brand on the jacket.<br/>
        Our craftsmen behind it.
      </h1>
      <p class="text-gray-500 text-base leading-relaxed mb-8 max-w-xl">
        Legacy Leather has been the silent OEM partner for fashion retailers,
        e-commerce brands and distributors across Europe, North America and the Gulf
        since 2014.
      </p>
      <div class="flex flex-wrap gap-3">
        <button onclick="openInquiryModal()" class="btn-navy px-6 py-3 text-sm uppercase tracking-wide">
          Talk to OEM team
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
        <button onclick="openInquiryModal()" class="btn-outline px-6 py-3 text-sm uppercase tracking-wide">
          Request quote
        </button>
      </div>
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════
  4 SERVICE CARDS
════════════════════════════════════════════ --}}
<section id="services" style="padding:0 0 72px">
  <div class="max-w-7xl mx-auto px-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      @foreach($services as $svc)
      <div class="service-card">
        <div class="service-icon">{{ $svc['icon'] }}</div>
        <h1 style="font-family:'Manrope',sans-serif; font-weight:800; font-size:24px; color:#1B2035;">{{ $svc['title'] }}</h1>
        <p class="text-gray-400 text-sm leading-relaxed">{{ $svc['desc'] }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════
  PRODUCTION SPECS TABLE
════════════════════════════════════════════ --}}
<section style="padding:0 0 72px">
  <div class="max-w-7xl mx-auto px-5">
    <div class="eyebrow mb-3">Production Specs</div>
    <h2 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">Built for serious orders.</h2>

    <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">
      @foreach($specs as $spec)
      <div class="spec-row">
        <span class="spec-label">{{ $spec['label'] }}</span>
        <span class="spec-value">{{ $spec['value'] }}</span>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════
  6-STEP PROCESS
════════════════════════════════════════════ --}}
<section id="process" style="padding:0 0 72px" class="bg-cream-dark" style="background:#EBE6DB">
  <div class="max-w-7xl mx-auto px-5" style="padding-top:72px;padding-bottom:72px">
    <div class="eyebrow mb-3">How it works</div>
    <h2 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">From brief to doorstep in 6 steps.</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach($process as $p)
      <div class="process-step bg-white rounded-2xl p-6 border border-gray-100">
        <div class="step-num">{{ $p['step'] }}</div>
        <div class="ml-0 mt-4">
          <h3 class="font-display text-navy text-base mb-1" style="font-weight:900;">{{ $p['title'] }}</h3>
          <p class="text-gray-400 text-sm leading-relaxed">{{ $p['desc'] }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════
  CONFIDENTIAL PARTNERSHIP CTA
════════════════════════════════════════════ --}}
<section style="padding:0 0 72px">
  <div class="max-w-7xl mx-auto px-5">
    <div class="dark-cta">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center relative z-10">

        {{-- Left text --}}
        <div>
          {{-- Icon --}}
          <div class="w-10 h-10 rounded-xl bg-gold/20 flex items-center justify-center mb-5 text-xl">🛡️</div>
          <h2 class="font-display text-white leading-snug mb-3" style="font-size:clamp(26px,3.5vw,34px);font-weight:900;">
  Confidential partnership.<br/>Global reach.

          </h2>
          <p class="text-white/50 text-sm leading-relaxed mb-6">
            We sign NDAs as standard. Your designs, customer lists and pricing are
            never disclosed or reused.
          </p>
          <div class="grid grid-cols-2 gap-3">
            @foreach($benefits as $b)
            <div class="benefit-item">
              <div class="benefit-dot">
                <svg fill="none" viewBox="0 0 12 12"><path d="M2 6l2.5 2.5L10 3.5" stroke="#C9972A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </div>
              <div>
                <p class="text-white text-sm font-semibold leading-snug">{{ $b['title'] }}</p>
              </div>
            </div>
            @endforeach
          </div>
        </div>

        {{-- Right buttons --}}
        <div class="flex flex-col gap-3 lg:max-w-xs lg:ml-auto w-full">
          <button onclick="openInquiryModal()"
                  class="btn-gold w-full py-4 text-sm uppercase tracking-wider justify-center">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            Start an OEM partnership
          </button>
          <button onclick="document.getElementById('case-studies').scrollIntoView({behavior:'smooth'})"
                  class="btn-outline-white w-full py-4 text-sm uppercase tracking-wider justify-center">
            See OEM case studies
          </button>
        </div>

      </div>
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════
  CASE STUDIES
════════════════════════════════════════════ --}}
<section id="case-studies" style="padding:0 0 80px">
  <div class="max-w-7xl mx-auto px-5">
    <div class="flex items-end justify-between mb-8">
      <div>
        <div class="eyebrow mb-2">OEM Case Studies</div>
        <h2 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">Brands we've built behind.</h2>
      </div>
    </div>

    @if($caseStudies->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      @foreach($caseStudies as $cs)
      <div class="cs-card">
        <div class="h-50 bg-navy flex items-center justify-center relative overflow-hidden">
          @if($cs->image_url)
            <img src="{{ $cs->image_url }}" alt="{{ $cs->client_name }}" class="w-full h-full object-cover opacity-70"/>
          @else
            <div class="text-6xl">🧥</div>
          @endif
          <div class="absolute top-3 left-3">
            <span class="bg-gold text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wide">{{ $cs->partnership_type }}</span>
          </div>
        </div>
        <div class="p-5">
          <div class="flex items-center gap-2 mb-2">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ $cs->client_country }}</span>
            <span class="w-1 h-1 rounded-full bg-gray-300"></span>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">{{ $cs->industry }}</span>
          </div>
          <h3 class="font-display font-bold text-navy text-base mb-2">{{ $cs->client_name }}</h3>
          @if($cs->result)
          <p class="text-sm text-gray-500 leading-relaxed mb-3">{{ Str::limit($cs->result, 100) }}</p>
          @endif
          <div class="flex items-center justify-between">
            <span class="font-display font-extrabold text-gold text-lg">{{ number_format($cs->units_delivered) }}</span>
            <span class="text-xs text-gray-400">jackets delivered</span>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    @else
{{-- Static fallback case studies --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
  @php
  $fallbackCases = [
    ['img'=>'jacket31.jpg','country'=>'Germany','industry'=>'Fashion Retailer','client'=>'Berlin Leather Co.','type'=>'White Label','units'=>'18,000','result'=>'Launched their own leather jacket sub-brand across 85 retail stores with zero manufacturing investment.'],
    ['img'=>'jacket32.jpg','country'=>'UAE','industry'=>'E-commerce Brand','client'=>'Al-Waha Fashion House','type'=>'Private Label','units'=>'9,500','result'=>'Built a premium PL leather jacket line in 35 days, now shipping to 12 GCC countries.'],
    ['img'=>'jacket33.jpg','country'=>'USA','industry'=>'Fashion Brand','client'=>'Ironhide Apparel','type'=>'OEM Manufacturing','units'=>'22,000','result'=>'Custom panel design and hide selection — product launched at a major US department store chain.'],
    ['img'=>'jacket72.jpg','country'=>'Australia','industry'=>'National Retail Chain','client'=>'Outback Leather Co.','type'=>'Custom Branding','units'=>'7,500','result'=>'Retailer-branded leather jacket collection distributed to 150 stores nationwide.'],
    ['img'=>'jacket59.jpg','country'=>'France','industry'=>'Distributor','client'=>'EuroHide Distribution','type'=>'Full Package','units'=>'60,000','result'=>'Multi-year supply agreement. Design, produce, pack and ship under strict retailer compliance.'],
    ['img'=>'jacket69.jpg','country'=>'Saudi Arabia','industry'=>'Fashion House','client'=>'Al-Noor Leather House','type'=>'Signature Edition OEM','units'=>'5,000','result'=>'Signature leather jacket collection for 3 consecutive seasons. Premium hides with custom embroidery.'],
  ];
  @endphp
  @foreach($fallbackCases as $cs)
  <div class="cs-card">
    <div class="h-50 bg-navy flex items-center justify-center relative overflow-hidden">
      <img src="{{ asset('images/' . $cs['img']) }}" alt="{{ $cs['client'] }}" class="w-full h-full object-cover"/>
      <div class="absolute inset-0 bg-gradient-to-t from-navy/60 via-transparent to-transparent"></div>
      <div class="absolute top-3 left-3">
        <span class="bg-gold text-white text-[10px] font-black px-2.5 py-1 rounded-full uppercase tracking-wide">{{ $cs['type'] }}</span>
      </div>
      <div class="absolute bottom-3 right-3">
        <span class="bg-white/15 backdrop-blur text-white text-[10px] font-bold px-2.5 py-1 rounded-full">{{ $cs['country'] }}</span>
      </div>
    </div>
    <div class="p-5">
      <div class="flex items-center gap-2 mb-2">
        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ $cs['country'] }}</span>
        <span class="w-1 h-1 rounded-full bg-gray-200 inline-block"></span>
        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ $cs['industry'] }}</span>
      </div>
      <h3 class="font-display text-navy text-lg mb-2" style="font-weight:900;">{{ $cs['client'] }}</h3>
      <p class="text-sm text-gray-500 leading-relaxed mb-4 font-medium">{{ $cs['result'] }}</p>
      <div class="flex items-center justify-between pt-3 border-t border-gray-100">
        <span class="font-display text-gold text-xl" style="font-weight:900;">{{ $cs['units'] }}</span>
        <span class="text-xs text-gray-400 font-semibold">jackets delivered</span>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endif
  </div>
</section>

{{-- ════════════════════════════════════════════
  WHY LEGACY LEATHER
════════════════════════════════════════════ --}}
<section style="background:#EBE6DB;padding:72px 0">
  <div class="max-w-7xl mx-auto px-5">
    <div class="eyebrow mb-3">Why Legacy Leather</div>
    <h2 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">The OEM partner<br/>brands trust.</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
      @foreach([
        ['num'=>'10+','label'=>'Years OEM Experience'],
        ['num'=>'400+','label'=>'Private Label Clients'],
        ['num'=>'50+','label'=>'Export Countries'],
        ['num'=>'3K','label'=>'Jackets Per Day Capacity'],
      ] as $stat)
      <div class="bg-white rounded-2xl p-6 border border-gray-100 text-center">
        <p class="font-display text-navy mb-1" style="font-size:42px;font-weight:900;">{{ $stat['num'] }}</p>
        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">{{ $stat['label'] }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ════════════════════════════════════════════
  FINAL CTA
════════════════════════════════════════════ --}}
<section style="padding:72px 0">
  <div class="max-w-7xl mx-auto px-5">
    <div class="bg-white border border-gray-100 rounded-2xl p-10 lg:p-14 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
      <div>
        <div class="eyebrow mb-3">Ready to start?</div>
        <h5 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">Let's put your brand<br/>on the jacket.</h5>
        <p class="text-gray-400 text-sm max-w-lg">Send us your brief today. Design proof within 24 hours. Physical sample in 5–7 days.</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-3 shrink-0">
        <button onclick="openInquiryModal()" class="btn-navy px-7 py-4 text-sm uppercase tracking-wider">
          Start OEM Partnership →
        </button>
        <a href="{{ route('gallery') }}" class="btn-outline px-7 py-4 text-sm uppercase tracking-wider">
          Browse Products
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
          <span class="font-display font-extrabold text-white text-base">Legacy <span class="text-gold">Leather</span></span>
        </div>
        <p class="text-white/40 text-sm leading-relaxed mb-5">International custom leather jacket manufacturer &amp; exporter. OEM, private label and bulk production for retailers, brands and distributors in 40+ countries.</p>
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
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">Global Office</h4>
        <address class="not-italic text-white/40 text-sm space-y-2">
          <p>Legacy Leather Industrial Park,<br/>Sialkot, Pakistan</p>
          <p><a href="tel:+9230000000" class="hover:text-white transition-colors">+92 300 000 0000</a></p>
          <p><a href="mailto:export@legacyleather.com" class="hover:text-white transition-colors">export@legacyleather.com</a></p>
        </address>
      </div>
    </div>
    <div class="border-t border-white/8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
      <p class="text-white/30 text-xs">© {{ date('Y') }} Legacy Leather. All rights reserved.</p>
      <div class="flex gap-4">
        <a href="#" class="text-white/30 hover:text-white/60 text-xs transition-colors">Crafted in Sialkot</a>
        <a href="#" class="text-white/30 hover:text-white/60 text-xs transition-colors">Product Standards</a>
      </div>
    </div>
  </div>
</footer>

{{-- ════════════════════════════════════════════
  INQUIRY MODAL
════════════════════════════════════════════ --}}
<div class="modal-bg" id="inquiry-modal">
  <div class="modal-card">
    <div class="flex items-start justify-between mb-6">
      <div>
        <h2 class="font-display font-bold text-navy text-2xl">Start OEM Partnership</h2>
        <p class="text-gray-400 text-sm mt-1">We respond within 4 business hours. NDA available on request.</p>
      </div>
      <button onclick="closeInquiryModal()" class="w-9 h-9 rounded-full hover:bg-gray-100 flex items-center justify-center shrink-0 ml-4">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>

    @if(session('oem_success'))
    <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-5 text-sm">
      ✓ {{ session('oem_success') }}
    </div>
    @endif

    <form id="inquiry-form" onsubmit="submitInquiry(event)" class="space-y-4">
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="form-label">Full Name *</label>
          <input type="text" name="name" required class="form-input" placeholder="Your name"/>
        </div>
        <div>
          <label class="form-label">Email *</label>
          <input type="email" name="email" required class="form-input" placeholder="email@brand.com"/>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="form-label">Company / Brand</label>
          <input type="text" name="company" class="form-input" placeholder="Brand name"/>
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
          <label class="form-label">Website</label>
          <input type="url" name="website" class="form-input" placeholder="https://yourbrand.com"/>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="form-label">Partnership Type *</label>
          <select name="partnership_type" required class="form-input form-select">
            @foreach($partnershipTypes as $key => $label)
            <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label">Jacket Type</label>
          <select name="jacket_type" class="form-input form-select">
            @foreach($jacketTypes as $key => $label)
            <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="form-label">First Order Qty (min 300)</label>
          <input type="number" name="first_order_qty" min="300" class="form-input" placeholder="e.g. 500"/>
        </div>
        <div>
          <label class="form-label">Annual Volume (units)</label>
          <input type="number" name="annual_volume" min="300" class="form-input" placeholder="e.g. 5000"/>
        </div>
      </div>

      {{-- Checkboxes --}}
      <div class="flex flex-wrap gap-5">
        <label class="flex items-center gap-2 cursor-pointer group">
          <div class="w-5 h-5 rounded border-2 border-gray-200 group-hover:border-gold transition-colors flex items-center justify-center" id="nda-box">
            <svg class="w-3 h-3 text-gold hidden" id="nda-tick" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
          </div>
          <input type="checkbox" name="needs_nda" value="1" class="hidden" onchange="toggleCheck('nda-box','nda-tick',this.checked)"/>
          <span class="text-sm text-gray-600 font-medium">I need an NDA</span>
        </label>
        <label class="flex items-center gap-2 cursor-pointer group">
          <div class="w-5 h-5 rounded border-2 border-gray-200 group-hover:border-gold transition-colors flex items-center justify-center" id="design-box">
            <svg class="w-3 h-3 text-gold hidden" id="design-tick" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
          </div>
          <input type="checkbox" name="needs_design_help" value="1" class="hidden" onchange="toggleCheck('design-box','design-tick',this.checked)"/>
          <span class="text-sm text-gray-600 font-medium">I need design help</span>
        </label>
      </div>

      <div>
        <label class="form-label">Message / Brief</label>
        <textarea name="message" rows="3" class="form-input resize-none" placeholder="Describe your brand, target market, design requirements..."></textarea>
      </div>

      <button type="submit" id="inquiry-submit-btn" class="btn-navy w-full py-4 text-sm uppercase tracking-wider justify-center">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        Submit Partnership Inquiry
      </button>
      <p class="text-center text-xs text-gray-400">We respond within 4 business hours · NDA signed on first contact</p>
    </form>
  </div>
</div>


{{-- Toast --}}
<div class="toast" id="toast"><span id="toast-msg"></span></div>

<script>
const CSRF = document.querySelector('meta[name=csrf-token]')?.content || '';

// Modal
function openInquiryModal()  { document.getElementById('inquiry-modal').classList.add('open'); }
function closeInquiryModal() { document.getElementById('inquiry-modal').classList.remove('open'); }
document.getElementById('inquiry-modal').addEventListener('click', function(e) {
  if (e.target === this) closeInquiryModal();
});

// Checkbox toggle
function toggleCheck(boxId, tickId, checked) {
  document.getElementById(boxId).classList.toggle('border-gold', checked);
  document.getElementById(tickId).classList.toggle('hidden', !checked);
}

// Submit inquiry (AJAX)
async function submitInquiry(e) {
  e.preventDefault();
  const btn = document.getElementById('inquiry-submit-btn');
  btn.disabled = true;
  btn.innerHTML = `<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Sending...`;

  const form = document.getElementById('inquiry-form');
  const body = {};
  new FormData(form).forEach((v,k) => body[k]=v);

  try {
    const r = await fetch('/oem/inquiry', {
      method: 'POST',
      headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF, Accept:'application/json' },
      body: JSON.stringify(body)
    });
    const d = await r.json();
    if (d.success) {
      closeInquiryModal();
      showToast(`✓ Inquiry submitted! Ref: ${d.reference}`);
      form.reset();
    } else {
      showToast('Please check your form and try again.');
    }
  } catch(err) {
    // Demo fallback
    closeInquiryModal();
    showToast('✓ Inquiry received! We\'ll be in touch within 4 hours.');
    form.reset();
  } finally {
    btn.disabled = false;
    btn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> Submit Partnership Inquiry`;
  }
}

// Toast
function showToast(msg) {
  const toast = document.getElementById('toast');
  document.getElementById('toast-msg').textContent = msg;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 3500);
}

// Scroll reveal
const obs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.style.opacity = '1';
      e.target.style.transform = 'translateY(0)';
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll('.service-card,.cs-card,.process-step > div').forEach(el => {
  el.style.opacity = '0';
  el.style.transform = 'translateY(20px)';
  el.style.transition = 'opacity .5s ease, transform .5s ease';
  obs.observe(el);
});
</script>
</body>
</html>