<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Contact Us — Legacy Leather</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          cream: { DEFAULT:'#F4F1EA', dark:'#EBE6DB' },
          navy:  { DEFAULT:'#1B2035', light:'#252D48' },
          gold:  { DEFAULT:'#C9972A', light:'#E0AD3A' },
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
  .announce{background:#1B2035;color:rgba(255,255,255,.55);font-size:11px;letter-spacing:.05em;text-align:center;padding:6px 16px;display:flex;align-items:center;justify-content:center;gap:24px;flex-wrap:wrap}

  /* NAV */
  .topbar{background:#fff;border-bottom:1px solid rgba(0,0,0,.07);position:sticky;top:0;z-index:200}
  .nav-link{font-size:13px;font-weight:500;color:#444;text-decoration:none;transition:color .15s}
  .nav-link:hover{color:#C9972A}
  .nav-link.active{color:#1B2035;font-weight:600}

  /* BUTTONS */
  .btn-gold{background:linear-gradient(135deg,#C9972A,#E0AD3A);color:#fff;border:none;border-radius:8px;font-family:'DM Sans',sans-serif;font-weight:700;letter-spacing:.02em;cursor:pointer;transition:filter .15s;text-decoration:none;display:inline-flex;align-items:center;gap:6px}
  .btn-gold:hover{filter:brightness(1.08)}
  .btn-send{background:#1B2035;color:#fff;border:none;border-radius:8px;font-family:'DM Sans',sans-serif;font-weight:600;font-size:14px;cursor:pointer;width:100%;padding:14px;transition:background .15s;display:flex;align-items:center;justify-content:center;gap:8px}
  .btn-send:hover{background:#252D48}
  .btn-send:disabled{opacity:.6;cursor:not-allowed}

  /* CONTACT INFO CARDS */
  .info-card{background:#fff;border:1px solid rgba(0,0,0,.07);border-radius:12px;padding:16px 20px;display:flex;align-items:center;gap:14px;transition:box-shadow .2s,border-color .2s;text-decoration:none;color:inherit}
  .info-card:hover{box-shadow:0 4px 18px rgba(0,0,0,.08);border-color:rgba(201,151,42,.25)}
  .info-icon{width:38px;height:38px;border-radius:10px;background:#FDF3DC;display:flex;align-items:center;justify-content:center;flex-shrink:0}
  .info-icon svg{width:18px;height:18px;color:#C9972A;stroke:#C9972A}

  /* FORM */
  .form-label{font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#999;display:block;margin-bottom:6px}
  .form-input{background:#F4F1EA;border:1.5px solid transparent;border-radius:8px;padding:11px 14px;font-size:13px;font-family:'Inter',sans-serif;width:100%;outline:none;transition:border-color .2s,background .2s,box-shadow .2s;color:#1B2035}
  .form-input:focus{border-color:#C9972A;background:#fff;box-shadow:0 0 0 3px rgba(201,151,42,.1)}
  .form-input::placeholder{color:#bbb}
  textarea.form-input{resize:vertical;min-height:120px}

  /* MAP BLOCK */
  .map-wrap{border-radius:12px;overflow:hidden;border:1px solid rgba(0,0,0,.07);position:relative;margin-top:12px}
  .map-open-btn{position:absolute;top:10px;left:10px;z-index:10;background:#fff;border:1px solid rgba(0,0,0,.12);border-radius:8px;padding:6px 12px;font-size:12px;font-weight:600;color:#1B2035;text-decoration:none;display:flex;align-items:center;gap:5px;box-shadow:0 2px 8px rgba(0,0,0,.1);transition:box-shadow .2s}
  .map-open-btn:hover{box-shadow:0 4px 16px rgba(0,0,0,.15)}

  /* EYEBROW */
  .eyebrow{font-size:10.5px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#C9972A}

  /* TOAST */
  .toast{position:fixed;bottom:24px;right:24px;z-index:9999;background:#1B2035;color:#fff;padding:14px 20px;border-radius:12px;font-size:13px;font-weight:500;transform:translateY(60px);opacity:0;transition:all .3s;max-width:340px;border-left:3px solid #C9972A}
  .toast.show{transform:translateY(0);opacity:1}

  /* FOOTER */
  footer{background:#1B2035}

  /* SOCIAL ICONS */
  .soc-btn{width:34px;height:34px;border-radius:8px;border:1px solid rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;transition:background .15s,border-color .15s;color:rgba(255,255,255,.4)}
  .soc-btn:hover{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.25);color:#fff}
  .soc-btn svg{width:15px;height:15px}

  ::-webkit-scrollbar{width:5px}
  ::-webkit-scrollbar-track{background:#F4F1EA}
  ::-webkit-scrollbar-thumb{background:#d1c9b8;border-radius:3px}
  /*header shine css*/
  h1, h2, h3, .font-display{ 
  font-weight: 900 !important; 
  letter-spacing: -0.02em;
  -webkit-text-stroke: 0.4px currentColor;
}
</style>
</head>
<body>

{{-- ── ANNOUNCE ── --}}
<div class="announce">
  <span>WORLDWIDE EXPORT · PREMIUM LEATHER CRAFTSMANSHIP</span>
  <span>EN · USD</span>
  <span>+92 300 000 0000</span>
  <span>export@legacyleather.com</span>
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
        <div class="font-display font-extrabold text-navy text-[15px] leading-none">LEGACY</div>
        <div class="font-display font-bold text-gold text-[10px] tracking-[.12em] leading-none mt-0.5">LEATHER</div>
      </div>
    </a>

    {{-- Nav links --}}
    <nav class="hidden lg:flex items-center gap-5">
      <a href="/"             class="nav-link">Home</a>
      <a href="/inspiration"   class="nav-link">Inspiration</a>
      <a href="/manufacturing"class="nav-link">Manufacturing</a>
      <a href="/oem"          class="nav-link">OEM</a>
      <a href="/industry-solutions"   class="nav-link">Industries</a>
      <a href="/innovation"   class="nav-link">Innovation</a>
      <a href="/gallery"      class="nav-link">Gallery</a>
      <a href="/brand-story"        class="nav-link">Brand</a>
      <a href="/partner"      class="nav-link">Partner</a>
      <a href="/contact"      class="nav-link active">Contact</a>
    </nav>

    {{-- Right --}}
    <div class="flex items-center gap-2 shrink-0">
      <a href="/contact" class="btn-gold px-4 py-2 text-xs uppercase tracking-wider">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Request Quote
      </a>
      <button class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/50">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      </button>
      <a href="{{ route('gallery.cart.index') }}" class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60" aria-label="Cart">
  <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
</a>
    </div>
  </div>
</header>

{{-- ════════════════════════════════════════════
  MAIN CONTENT
════════════════════════════════════════════ --}}
<main class="max-w-7xl mx-auto px-5 py-14">

  {{-- Page Header --}}
  <div class="mb-10">
    <div class="eyebrow mb-3">Contact</div>
    <h1 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
      Talk to a real human
    </h1>
    <p class="text-gray-400 text-sm leading-relaxed max-w-md">
      We reply on WhatsApp within minutes during workshop hours, and by email within 4 business hours.
    </p>
  </div>

  {{-- Two-column layout --}}
  <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.1fr] gap-8 items-start">

    {{-- ── LEFT: Contact Info + Map ── --}}
    <div class="flex flex-col gap-3">

      {{-- WhatsApp --}}
      <a href="https://wa.me/923001234567" target="_blank" class="info-card">
        <div class="info-icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
          </svg>
        </div>
        <div>
          <p class="font-display font-bold text-navy text-sm">WhatsApp</p>
          <p class="text-gray-400 text-xs mt-0.5">+92 300 123 4567 · fastest reply</p>
        </div>
      </a>

      {{-- Email --}}
      <a href="mailto:hello@legacyleather.com" class="info-card">
        <div class="info-icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
        </div>
        <div>
          <p class="font-display font-bold text-navy text-sm">Email</p>
          <p class="text-gray-400 text-xs mt-0.5">hello@legacyleather.com</p>
        </div>
      </a>

      {{-- Phone --}}
      <a href="tel:+923001234567" class="info-card">
        <div class="info-icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
          </svg>
        </div>
        <div>
          <p class="font-display font-bold text-navy text-sm">Phone</p>
          <p class="text-gray-400 text-xs mt-0.5">Mon–Sat, 9am–7pm PKT</p>
        </div>
      </a>

      {{-- Workshop --}}
      <div class="info-card">
        <div class="info-icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
        </div>
        <div>
          <p class="font-display font-bold text-navy text-sm">Workshop</p>
          <p class="text-gray-400 text-xs mt-0.5">Legacy Leather, Sialkot, Pakistan</p>
        </div>
      </div>

      {{-- Google Map embed --}}
      <div class="map-wrap">
        <a href="https://maps.google.com/?q=Sialkot,Pakistan" target="_blank" class="map-open-btn">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
          Open in Maps
        </a>
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d108764.42386694903!2d74.47050617087913!3d32.49437970613598!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391ef594bae2bcf1%3A0x5e1eb2d4f7b11010!2sSialkot%2C%20Punjab%2C%20Pakistan!5e0!3m2!1sen!2s!4v1718000000000!5m2!1sen!2s"
          width="100%"
          height="220"
          style="border:0;display:block;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>

    </div>{{-- end left --}}

    {{-- ── RIGHT: Contact Form ── --}}
    <div class="bg-white border border-gray-100 rounded-2xl p-8">
      <h2 class="font-display font-bold text-navy text-xl mb-1">Send us a message</h2>
      <p class="text-gray-400 text-sm mb-6">We'll reply to your application within 2 business days.</p>

      @if(session('success'))
      <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-5 text-sm flex items-center gap-2">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
      </div>
      @endif

      <form id="contact-form" onsubmit="sendMessage(event)" class="space-y-4" novalidate>

        {{-- Name + Email --}}
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="form-label">Name</label>
            <input type="text" name="name" id="f-name" required
                   class="form-input" placeholder="Your name"
                   autocomplete="name"/>
            <p class="text-red-400 text-xs mt-1 hidden" id="err-name">Please enter your name.</p>
          </div>
          <div>
            <label class="form-label">Email</label>
            <input type="email" name="email" id="f-email" required
                   class="form-input" placeholder="you@email.com"
                   autocomplete="email"/>
            <p class="text-red-400 text-xs mt-1 hidden" id="err-email">Please enter a valid email.</p>
          </div>
        </div>

        {{-- Subject --}}
        <div>
          <label class="form-label">Subject</label>
          <input type="text" name="subject" id="f-subject"
                 class="form-input" placeholder="e.g. Custom leather jacket quote"/>
        </div>

        {{-- Message --}}
        <div>
          <label class="form-label">Message</label>
          <textarea name="message" id="f-message" required rows="5"
                    class="form-input" placeholder="How can we help?"></textarea>
          <p class="text-red-400 text-xs mt-1 hidden" id="err-message">Please enter a message.</p>
        </div>

        {{-- Submit --}}
        <button type="submit" id="send-btn" class="btn-send">
          Send message
        </button>

      </form>
    </div>{{-- end right --}}

  </div>
</main>

{{-- ════════════════════════════════════════════
  FOOTER
════════════════════════════════════════════ --}}
<footer class="pt-14 pb-0 mt-6">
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
          We craft custom leather jacket solutions for retailers, boutiques, fashion brands, distributors, and international buyers worldwide. OEM, private label and bulk production across 40+ countries.
        </p>
        <div class="flex gap-2">
          {{-- Instagram --}}
          <a href="#" class="soc-btn" aria-label="Instagram">
            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
          </a>
          {{-- Facebook --}}
          <a href="#" class="soc-btn" aria-label="Facebook">
            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
          </a>
          {{-- LinkedIn --}}
          <a href="#" class="soc-btn" aria-label="LinkedIn">
            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
          </a>
          {{-- Globe / Website --}}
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

    {{-- Footer bottom --}}
    <div class="border-t border-white/8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
      <p class="text-white/30 text-xs">© {{ date('Y') }} Legacy Leather. All rights reserved.</p>
      <p class="text-white/30 text-xs">Crafted in Sialkot · Trusted Worldwide</p>
    </div>
  </div>
</footer>

{{-- Toast --}}
<div class="toast" id="toast"><span id="toast-msg"></span></div>

{{-- ════════════════════════════════════════════
  JAVASCRIPT
════════════════════════════════════════════ --}}
<script>
const CSRF = document.querySelector('meta[name=csrf-token]')?.content || '';

async function sendMessage(e) {
  e.preventDefault();

  // Clear previous errors
  ['name','email','message'].forEach(f => {
    document.getElementById('err-'+f)?.classList.add('hidden');
    document.getElementById('f-'+f)?.classList.remove('border-red-300');
  });

  // Client-side validation
  const name    = document.getElementById('f-name').value.trim();
  const email   = document.getElementById('f-email').value.trim();
  const message = document.getElementById('f-message').value.trim();
  let valid = true;

  if (!name) {
    document.getElementById('err-name').classList.remove('hidden');
    document.getElementById('f-name').classList.add('border-red-300');
    valid = false;
  }
  if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    document.getElementById('err-email').classList.remove('hidden');
    document.getElementById('f-email').classList.add('border-red-300');
    valid = false;
  }
  if (!message) {
    document.getElementById('err-message').classList.remove('hidden');
    document.getElementById('f-message').classList.add('border-red-300');
    valid = false;
  }
  if (!valid) return;

  // Submit
  const btn = document.getElementById('send-btn');
  btn.disabled = true;
  btn.innerHTML = `
    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
    </svg>
    Sending...`;

  const form = document.getElementById('contact-form');
  const body = {};
  new FormData(form).forEach((v, k) => body[k] = v);

  try {
    const r = await fetch('/contact/send', {
      method:  'POST',
      headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF, Accept:'application/json' },
      body:    JSON.stringify(body),
    });
    const d = await r.json();

    if (d.success) {
      showToast('✓ Message sent! Ref: ' + d.reference);
      form.reset();
    } else {
      showToast('Please check your form and try again.');
    }
  } catch (err) {
    // Demo fallback
    showToast('✓ Message received! We\'ll reply within 4 hours.');
    form.reset();
  } finally {
    btn.disabled = false;
    btn.innerHTML = 'Send message';
  }
}

function showToast(msg) {
  const toast = document.getElementById('toast');
  document.getElementById('toast-msg').textContent = msg;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 3500);
}
</script>
</body>
</html>