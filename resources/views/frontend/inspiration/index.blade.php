<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Inspiration & Legacy Journey — Legacy Leather</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{colors:{cream:{DEFAULT:'#F4F1EA',dark:'#EBE6DB'},navy:{DEFAULT:'#1B2035',light:'#252D48'},gold:{DEFAULT:'#C9A227',light:'#E0B84A',pale:'#FBF3DC'}},fontFamily:{sans:['Inter','sans-serif'],display:['"DM Sans"','Inter','sans-serif']}}}}</script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#fff;font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased;color:#1B1B1B}
.font-display {
    font-family: 'DM Sans', sans-serif;
    font-weight: 800 !important;
}
.announce{background:#1B2035;color:rgba(255,255,255,.55);font-size:11px;letter-spacing:.05em;text-align:center;padding:6px 16px;display:flex;align-items:center;justify-content:center;gap:20px;flex-wrap:wrap}
.topbar{background:#fff;border-bottom:1px solid rgba(0,0,0,.07);position:sticky;top:0;z-index:200}
.nav-link{font-size:13px;font-weight:500;color:#444;text-decoration:none;transition:color .15s}
.nav-link:hover,.nav-link.active{color:#C9A227}
.btn-gold{background:linear-gradient(135deg,#C9A227,#E0B84A);color:#fff;border:none;border-radius:8px;font-family:'DM Sans',sans-serif;font-weight:700;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:filter .15s}
.btn-gold:hover{filter:brightness(1.08)}
.btn-outline-gold{border:1.5px solid #C9A227;color:#C9A227;border-radius:8px;font-family:'DM Sans',sans-serif;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:all .2s}
.btn-outline-gold:hover{background:#C9A227;color:#fff}

h1,h2,h3,.font-display{font-weight:900!important;letter-spacing:-0.02em}

/* HERO */
.hero-inspiration{position:relative;overflow:hidden;min-height:100vh;display:flex;align-items:center;background:#1B2035}
.hero-inspiration::before{content:'';position:absolute;inset:0;background:linear-gradient(180deg,rgba(13,17,28,.45) 0%,rgba(13,17,28,.6) 55%,rgba(13,17,28,.82) 100%);z-index:1}
.hero-inspiration::after{content:'';position:absolute;inset:0;background:radial-gradient(circle at 75% 25%,rgba(201,162,39,.2),transparent 55%);z-index:1;pointer-events:none}
.hero-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center 30%}

/* LUXURY CARD */
.lux-card{background:#fff;border:1px solid rgba(201,162,39,.25);border-radius:16px;box-shadow:0 10px 40px rgba(27,32,53,.06);transition:transform .3s ease,box-shadow .3s ease;overflow:hidden}
.lux-card:hover{transform:translateY(-6px);box-shadow:0 24px 60px rgba(201,162,39,.18);border-color:#C9A227}
.lux-card .img-wrap{overflow:hidden}
.lux-card .img-wrap img{transition:transform .5s ease}
.lux-card:hover .img-wrap img{transform:scale(1.08)}

/* TIMELINE */
.timeline-line{position:absolute;left:50%;top:0;bottom:0;width:2px;background:linear-gradient(#C9A227,rgba(201,162,39,.15));transform:translateX(-50%)}
.timeline-dot{width:14px;height:14px;border-radius:50%;background:#C9A227;box-shadow:0 0 0 5px #FBF3DC}

/* PROCESS STEP */
.step-circle{width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#C9A227,#E0B84A);color:#fff;display:flex;align-items:center;justify-content:center;font-family:'DM Sans',sans-serif;font-weight:800;font-size:18px;flex-shrink:0}

/* GALLERY */
.gallery-item{position:relative;border-radius:14px;overflow:hidden;cursor:pointer}
.gallery-item img{transition:transform .5s ease}
.gallery-item:hover img{transform:scale(1.1)}
.gallery-overlay{position:absolute;inset:0;background:linear-gradient(to top,rgba(27,32,53,.85),transparent 60%);opacity:0;transition:opacity .3s ease;display:flex;align-items:flex-end;padding:14px}
.gallery-item:hover .gallery-overlay{opacity:1}

/* CTA */
.cta-section{background:linear-gradient(135deg,#1B2035,#252D48);position:relative;overflow:hidden}
.cta-section::before{content:'';position:absolute;inset:0;background:radial-gradient(circle at 20% 20%,rgba(201,162,39,.15),transparent 50%)}

footer{background:#1B2035}
::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:#F4F1EA}::-webkit-scrollbar-thumb{background:#d1c9b8;border-radius:3px}
</style>
</head>
<body>

@php
    // Fallback jacket images (used when a record has no image set)
    $fallbackImages = ['/images/jacket1.jpg','/images/jacket2.jpg','/images/jacket3.jpg','/images/jacket4.jpg','/images/jacket5.jpg','/images/jacket6.jpg','/images/jacket7.jpg','/images/jacket8.jpg','/images/jacket9.jpg','/images/jacket10.jpg'];
    $fbi = 0;
    $nextFallback = function() use (&$fbi, $fallbackImages) {
        $img = $fallbackImages[$fbi % count($fallbackImages)];
        $fbi++;
        return $img;
    };
@endphp

<!-- ANNOUNCE -->
<div class="announce">
  <span>WORLDWIDE EXPORT</span><span>·</span><span>PREMIUM LEATHER CRAFTSMANSHIP</span>
  <span>·</span><span>EN · USD</span><span>·</span><span>+92 300 000 0000</span>
  <span>·</span><span>export@legacyleather.com</span>
</div>

<!-- NAV -->
<header class="topbar">
  <div class="max-w-7xl mx-auto px-5 flex items-center justify-between h-14 gap-4">
    <a href="/" class="flex items-center gap-2.5 shrink-0">
      <div class="w-8 h-8 bg-navy rounded-lg flex items-center justify-center"><span class="text-white font-display font-extrabold text-sm">L</span></div>
      <div><span class="font-display font-extrabold text-navy text-[15px]">LEGACY</span><br/><span class="text-gold font-display font-bold text-[11px] tracking-wider leading-none">LEATHER</span></div>
    </a>
    <nav class="hidden lg:flex items-center gap-5">
      <a href="/"              class="nav-link">Home</a>
      <a href="{{ route('inspiration') }}" class="nav-link active font-semibold" style="color:#C9A227">Inspiration</a>
      <a href="/manufacturing" class="nav-link">Manufacturing</a>
      <a href="/oem"           class="nav-link">OEM</a>
      <a href="/industry-solutions" class="nav-link">Industries</a>
      <a href="/innovation"    class="nav-link">Innovation</a>
      <a href="{{ route('gallery') }}"      class="nav-link">Gallery</a>
      <a href="{{ route('brand-story') }}" class="nav-link">Brand</a>
      <a href="{{ route('partner') }}"     class="nav-link">Partners</a>
      <a href="{{ route('contact') }}"     class="nav-link">Contact</a>
    </nav>
    <div class="flex items-center gap-2 shrink-0">
      <a href="/contact" class="btn-gold px-4 py-2 text-xs uppercase tracking-wider">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Request Quote
      </a>
      <a href="{{ route('gallery.cart.index') }}" class="relative w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60" aria-label="Cart">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
      </a>
    </div>
  </div>
</header>

<!-- 1. HERO BANNER -->
<section class="hero-inspiration">
  <img src="{{ asset($story->image ?? $nextFallback()) }}" class="hero-img" alt="Legacy Leather Inspiration">
  <div class="max-w-5xl mx-auto px-5 relative z-10 text-center" data-aos="fade-up">
    <p class="text-gold font-display font-bold text-xs uppercase tracking-[0.3em] mb-4">Inspiration & Legacy Journey</p>
    <h1 class="text-white font-display" style="font-size:clamp(36px,6vw,72px);line-height:1.05;">{{ $story->title ?? 'Every Stitch Tells A Story' }}</h1>
    <p class="text-white/60 text-base md:text-lg mt-6 max-w-2xl mx-auto">{{ $story->short_description ?? 'Discover the passion, heritage, and craftsmanship behind every Legacy Leather jacket.' }}</p>
    <a href="#story" class="btn-gold px-6 py-3 text-xs uppercase tracking-wider mt-8 inline-flex">Explore Our Story</a>
  </div>
</section>

<!-- 2. STORY OF INSPIRATION -->
<section id="story" class="max-w-7xl mx-auto px-5 py-20 md:py-28">
  <div class="grid md:grid-cols-2 gap-14 items-center">
    <div data-aos="fade-right">
      <p class="text-[11px] font-bold tracking-widest text-gold uppercase mb-3">Our Story</p>
      <h1 style="
    font-family:'Manrope', sans-serif;
    font-weight:800;
    font-size:80px;
    line-height:1.05;
    color:#1B2035;
">
    {{ $story->title ?? 'The Story Behind Legacy Leather' }}
</h1>
      <p class="text-gray-500 leading-relaxed mt-6 text-[15px]">{{ $story->description ?? 'Legacy Leather was born from a simple belief: that a jacket should outlive trends and carry a story of its own. Every hide we select, every stitch we place, is guided by decades of hands-on mastery.' }}</p>
    </div>
    <div class="lux-card" data-aos="fade-left">
      <div class="img-wrap">
        <img src="{{ asset($nextFallback()) }}" class="w-full h-[420px] object-cover" alt="Legacy Leather story">
      </div>
    </div>
  </div>
</section>

<!-- 3. FOUNDER VISION -->
<section class="bg-cream py-20 md:py-28">
  <div class="max-w-5xl mx-auto px-5 text-center" data-aos="fade-up">
    <p class="text-[11px] font-bold tracking-widest text-gold uppercase mb-3">Founder's Vision</p>
    <h1 style="
    font-family: Arial Black, sans-serif !important;
    font-weight: 900 !important;
    font-size: clamp(26px, 4vw, 40px);
    line-height: 1.05;
    color: #1B2035;
">
    "A Jacket Should Be Worn For A Lifetime, Not A Season."
</h1>
    <p class="text-gray-500 leading-relaxed max-w-2xl mx-auto text-[15px]">Our founder set out with one uncompromising rule — never sacrifice quality for speed. That principle still guides every jacket that leaves our workshop today, decades later.</p>
  </div>
</section>

<!-- 4. JOURNEY TIMELINE -->
<section class="max-w-5xl mx-auto px-5 py-20 md:py-28">
  <div class="text-center mb-16" data-aos="fade-up">
    <p class="text-[11px] font-bold tracking-widest text-gold uppercase mb-3">Our Journey</p>
    <h2 style="
    font-family: Arial Black, sans-serif !important;
    font-weight: 900 !important;
    font-size: clamp(28px,4vw,44px);
    line-height: 1.05;
    color: #1B2035;
">
    The Legacy Timeline
</h2>
  </div>
  <div class="relative">
    <div class="timeline-line hidden md:block"></div>
    <div class="space-y-12 md:space-y-0">
      @foreach($journeys as $journey)
      <div class="md:grid md:grid-cols-2 md:gap-10 items-center relative {{ $loop->even ? '' : '' }}" data-aos="fade-up">
        <div class="{{ $loop->even ? 'md:order-2 md:text-left' : 'md:text-right' }}">
          <div class="lux-card p-6 inline-block text-left w-full md:max-w-sm {{ $loop->even ? '' : 'md:ml-auto' }}">
            <p class="text-gold font-display font-extrabold text-2xl mb-1">{{ $journey->year }}</p>
            <h3 class="font-display font-bold text-navy text-lg mb-2">{{ $journey->title }}</h3>
            <p class="text-gray-500 text-sm leading-relaxed">{{ $journey->description }}</p>
          </div>
        </div>
        <div class="hidden md:flex {{ $loop->even ? 'md:order-1 justify-end' : 'justify-start' }} items-center relative">
          <div class="timeline-dot absolute left-1/2 -translate-x-1/2 z-10" style="left:{{ $loop->even ? '0' : 'auto' }};right:{{ $loop->even ? 'auto' : '0' }};transform:translateX({{ $loop->even ? '-50%' : '50%' }})"></div>
          <img src="{{ asset($journey->image ?? $nextFallback()) }}" class="w-full max-w-[220px] h-[140px] object-cover rounded-xl border border-gold/30" alt="{{ $journey->title }}">
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- 5. LEATHER CRAFT PROCESS -->
<section class="bg-navy py-20 md:py-28">
  <div class="max-w-7xl mx-auto px-5">
    <div class="text-center mb-16" data-aos="fade-up">
      <p class="text-[11px] font-bold tracking-widest text-gold uppercase mb-3">Craftsmanship</p>
      <h2 style="
    font-family: Arial Black, sans-serif !important;
    font-weight: 900 !important;
    font-size: clamp(28px,4vw,44px);
    line-height: 1.05;
    color: #fff;
">
    The Leather Craft Process
</h2>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-6">
      @foreach($processes as $process)
      <div class="text-center" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
        <div class="step-circle mx-auto mb-4">{{ str_pad($process->step_number, 2, '0', STR_PAD_LEFT) }}</div>
        <h3 class="font-display font-bold text-white text-base mb-2">{{ $process->title }}</h3>
        <p class="text-white/50 text-xs leading-relaxed">{{ $process->description }}</p>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- 6. INSPIRATION CATEGORIES -->
<section class="max-w-7xl mx-auto px-5 py-20 md:py-28">
  <div class="text-center mb-16" data-aos="fade-up">
    <p class="text-[11px] font-bold tracking-widest text-gold uppercase mb-3">Explore</p>
    <h2 style="
    font-family: Arial Black, sans-serif !important;
    font-weight: 900 !important;
    font-size: clamp(28px,4vw,44px);
    line-height: 1.05;
    color: #1B2035;
">
    Inspiration Categories
</h2>
  </div>
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
    @foreach($categories as $category)
    <div class="lux-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
      <div class="img-wrap">
        <img src="{{ asset($category->image ?? $nextFallback()) }}" class="w-full h-[200px] object-cover" alt="{{ $category->title }}">
      </div>
      <div class="p-5">
        <h3 class="font-display font-bold text-navy text-base mb-1">{{ $category->title }}</h3>
        <p class="text-gray-500 text-xs leading-relaxed">{{ $category->description }}</p>
      </div>
    </div>
    @endforeach
  </div>
</section>

<!-- 7. GALLERY -->
<section class="bg-cream py-20 md:py-28">
  <div class="max-w-7xl mx-auto px-5">
    <div class="text-center mb-16" data-aos="fade-up">
      <p class="text-[11px] font-bold tracking-widest text-gold uppercase mb-3">Gallery</p>
      <h2 style="
    font-family: Arial Black, sans-serif !important;
    font-weight: 900 !important;
    font-size: clamp(28px,4vw,44px);
    line-height: 1.05;
    color: #1B2035;
">
    Moments Of Craft
</h2>
    </div>
    <div class="columns-2 sm:columns-3 lg:columns-4 gap-4 space-y-4">
      @foreach($gallery as $item)
      <div class="break-inside-avoid gallery-item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
       <img src="{{ asset($item->image ?? $nextFallback()) }}" class="w-full object-cover" style="height:240px" alt="{{ $item->title }}">
        <div class="gallery-overlay">
          <p class="text-white font-display font-bold text-sm">{{ $item->title }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- 8. FUTURE VISION -->
<section class="max-w-5xl mx-auto px-5 py-20 md:py-28 text-center" data-aos="fade-up">
  <p class="text-[11px] font-bold tracking-widest text-gold uppercase mb-3">Looking Ahead</p>
  <h2 class="mb-6" style="
    font-family: Arial Black, sans-serif !important;
    font-weight: 900 !important;
    font-size: clamp(26px,4vw,40px);
    line-height: 1.05;
    color: #1B2035;
">
    The Future Of Legacy
</h2>
  <p class="text-gray-500 leading-relaxed max-w-2xl mx-auto text-[15px]">As we look forward, our promise remains unchanged: genuine materials, honest craftsmanship, and jackets built to be passed down. The next chapter of Legacy Leather is being written with every stitch we make today.</p>
</section>

<!-- 9. CTA SECTION -->
<section class="cta-section py-20">
  <div class="max-w-4xl mx-auto px-5 text-center relative z-10" data-aos="zoom-in">
    <h2 class="mb-4" style="
    font-family: Arial Black, sans-serif !important;
    font-weight: 900 !important;
    font-size: clamp(26px,4vw,42px);
    line-height: 1.05;
    color: #fff;
">
    Begin Your Own Legacy
</h2>
    <p class="text-white/60 mb-8 max-w-xl mx-auto text-[15px]">Explore our collections or design a custom leather jacket that carries your story forward.</p>
    <div class="flex flex-wrap items-center justify-center gap-4">
      <a href="{{ route('gallery') }}" class="btn-gold px-7 py-3 text-xs uppercase tracking-wider">Browse Gallery</a>
      <a href="/inspiration" class="btn-outline-gold px-7 py-3 text-xs uppercase tracking-wider" style="border-color:#E0B84A;color:#E0B84A">Inspire With Legacy</a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="mt-0 pt-12 pb-0">
  <div class="max-w-7xl mx-auto px-5">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-10">
      <div>
        <div class="flex items-center gap-2 mb-4">
          <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center"><span class="text-white font-display font-extrabold text-sm">L</span></div>
          <div><span class="font-display font-extrabold text-white text-base">LEGACY</span><br/><span class="text-gold font-display font-bold text-[11px]">LEATHER</span></div>
        </div>
        <p class="text-white/40 text-sm leading-relaxed mb-5">We craft custom leather jackets for men, women, and kids — private label, OEM and bulk production for retailers, brands, and distributors worldwide. Genuine leather, hand-finished, exported to 40+ countries.</p>
        <div class="flex gap-2">
          @foreach(['ig','fb','li','yt'] as $s)
          <a href="#" class="w-8 h-8 rounded-full bg-white/8 hover:bg-gold flex items-center justify-center text-white/50 hover:text-white text-[10px] font-bold uppercase transition-colors">{{ $s }}</a>
          @endforeach
        </div>
      </div>
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">COMPANY</h4>
        <ul class="space-y-2.5">
          @foreach([['Brand Story','brand-story'], ['Manufacturing','manufacturing'], ['Explore Our Brand','inspiration'], ['Certifications','certifications'], ['Global Projects','global-projects'],] as $item)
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
          <p><a href="tel:+9230000000000" class="hover:text-white transition-colors">+92 300 000 0000</a></p>
          <p><a href="mailto:export@legacyleather.com" class="hover:text-white transition-colors">export@legacyleather.com</a></p>
        </address>
      </div>
    </div>
    <div class="border-t border-white/8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
      <p class="text-white/30 text-xs">© {{ date('Y') }} Legacy Leather. All rights reserved.</p>
      <div class="flex gap-4">
        <a href="#" class="text-white/30 hover:text-white/60 text-xs">Crafted in Sialkot · Trusted Worldwide</a>
      </div>
    </div>
  </div>
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 800, once: true, easing: 'ease-out-cubic' });
</script>
</body>
</html>