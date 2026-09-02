<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Customer Gallery — Legacy Leather Jackets</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{colors:{cream:{DEFAULT:'#F4F1EA',dark:'#EBE6DB'},navy:{DEFAULT:'#1B2035',light:'#252D48'},gold:{DEFAULT:'#C9972A',light:'#E0AD3A',pale:'#FDF3DC'}},fontFamily:{sans:['Inter','sans-serif'],display:['"DM Sans"','Inter','sans-serif']}}}}</script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,700&family=Inter:wght@300;400;500;600&display=optional" rel="stylesheet"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#F4F1EA;font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased}
.font-display{font-family:'DM Sans',sans-serif}
.announce{background:#1B2035;color:rgba(255,255,255,.55);font-size:11px;letter-spacing:.05em;text-align:center;padding:6px 16px;display:flex;align-items:center;justify-content:center;gap:20px;flex-wrap:wrap}
.topbar{background:#fff;border-bottom:1px solid rgba(0,0,0,.07);position:sticky;top:0;z-index:200}
.nav-link{font-size:13px;font-weight:500;color:#444;text-decoration:none;transition:color .15s}
.nav-link:hover,.nav-link.active{color:#C9972A}
.btn-gold{background:linear-gradient(135deg,#C9972A,#E0AD3A);color:#fff;border:none;border-radius:8px;font-family:'DM Sans',sans-serif;font-weight:700;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:filter .15s}
.btn-gold:hover{filter:brightness(1.08)}

/* GALLERY CARD */
.gcard{position:relative;border-radius:12px;overflow:hidden;background:#fff;border:1px solid rgba(0,0,0,.06);cursor:pointer;transition:transform .25s ease,box-shadow .25s ease}
.gcard:hover{transform:translateY(-4px) scale(1.02);box-shadow:0 16px 48px rgba(0,0,0,.15)}
.gcard img{width:100%;height:100%;object-fit:contain;background:#F8F6F0;padding:12px;transition:transform .4s ease}
.gcard:hover img{transform:scale(1.08)}

/* LEGACY LEATHER RIBBON (top-left gold diagonal) */
.ribbon{position:absolute;top:0;left:0;width:72px;height:72px;overflow:hidden;z-index:10;pointer-events:none}
.ribbon::before{content:'LEGACY';position:absolute;top:14px;left:-20px;width:90px;text-align:center;background:linear-gradient(135deg,#C9972A,#E0AD3A);color:#fff;font-size:7px;font-weight:800;letter-spacing:.1em;padding:4px 0;transform:rotate(-45deg);transform-origin:center}

/* HOVER OVERLAY */
.hover-info{position:absolute;bottom:0;left:0;right:0;background:linear-gradient(to top,rgba(27,32,53,.92) 0%,transparent 100%);padding:14px 12px 12px;transform:translateY(100%);transition:transform .25s ease;border-radius:0 0 12px 12px}
.gcard:hover .hover-info{transform:translateY(0)}

/* BADGE */
.badge-hot{background:#ef4444;color:#fff}
.badge-new{background:#22c55e;color:#fff}
.badge-gold{background:#C9972A;color:#fff}
.badge-limited{background:#7c3aed;color:#fff}

/* TOAST */
.toast{position:fixed;bottom:24px;right:24px;z-index:9999;background:#1B2035;color:#fff;padding:14px 20px;border-radius:12px;font-size:13px;font-weight:500;transform:translateY(60px);opacity:0;transition:all .3s;max-width:320px;border-left:3px solid #C9972A;display:flex;align-items:center;gap:10px}
.toast.show{transform:translateY(0);opacity:1}

/* CART BADGE */
.cart-badge{position:absolute;top:-5px;right:-5px;width:18px;height:18px;background:#C9972A;border-radius:50%;color:#fff;font-size:9px;font-weight:800;display:flex;align-items:center;justify-content:center}

footer{background:#1B2035}
::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:#F4F1EA}::-webkit-scrollbar-thumb{background:#d1c9b8;border-radius:3px}
/*header shine css*/
h1, h2, h3, .font-display{ 
  font-weight: 900 !important; 
  letter-spacing: -0.02em;
  -webkit-text-stroke: 0.4px currentColor;
}
</style>
</head>
<body>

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
      <a href="/"             class="nav-link">Home</a>
      <a href="/inspiration"   class="nav-link">Inspiration</a>
      <a href="/manufacturing"class="nav-link">Manufacturing</a>
      <a href="/oem"          class="nav-link">OEM</a>
      <a href="/industry-solutions"   class="nav-link">Industries</a>
      <a href="/innovation"   class="nav-link">Innovation</a>
      <a href="{{ route('gallery') }}"      class="nav-link active font-semibold" style="color:#C9972A">Gallery</a>
      <a href="{{ route('brand-story') }}"        class="nav-link">Brand</a>
      <a href="{{ route('partner') }}"     class="nav-link">Partners</a>
      <a href="{{ route('contact') }}"      class="nav-link">Contact</a>
    </nav>
    <div class="flex items-center gap-2 shrink-0">
      <a href="/contact" class="btn-gold px-4 py-2 text-xs uppercase tracking-wider">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Request Quote
      </a>
      <button class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60" aria-label="Search">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      </button>
      <a href="{{ route('gallery.cart.index') }}" class="relative w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60" aria-label="Cart">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
        <span id="cart-badge" class="cart-badge hidden">0</span>
      </a>
    </div>
  </div>
</header>

<!-- PAGE -->
<main class="max-w-7xl mx-auto px-5 py-12">
  <!-- Header -->
  <div class="mb-8">
    <p class="text-[11px] font-bold tracking-widest text-gold uppercase mb-2">Gallery</p>
    <h1 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">Customer-designed<br/>leather jackets</h1>
    <p class="text-gray-400 text-sm">Every jacket below was crafted in our workshop for a real client.</p>
  </div>

  <!-- Category filter -->
  <div class="flex flex-wrap gap-2 mb-8">
    @foreach($categories as $key=>$label)
    <a href="{{ route('gallery',['category'=>$key]) }}"
       class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider border transition-all
              {{ ($category??'all')===$key ? 'bg-navy text-white border-navy' : 'bg-white text-gray-500 border-gray-200 hover:border-gold hover:text-gold' }}">
      {{ $label }}
    </a>
    @endforeach
  </div>

  <!-- Masonry-style grid -->
  <div class="columns-2 sm:columns-3 lg:columns-4 xl:columns-5 gap-3 space-y-3" id="gallery-grid">
    @foreach($products as $product)
    <div class="break-inside-avoid">
      <div class="gcard" style="height:{{ [160,180,200,170,190][$loop->index % 5] }}px"
           onclick="window.location='{{ route('gallery.product.show', $product->slug) }}'">

        <!-- Ribbon -->
        <div class="ribbon"></div>

        <!-- Badge -->
        @if($product->badge)
        <span class="absolute top-3 right-3 z-10 badge-{{ strtolower($product->badge) }} text-[9px] font-extrabold px-2 py-0.5 rounded-full uppercase tracking-wide">{{ $product->badge }}</span>
        @endif

        <!-- Image -->
        <img src="{{ asset($product->image) }}"
             alt="{{ $product->name }}"
             loading="lazy"
             style="height:100%"
             onerror="this.onerror=null;this.style.padding='30%';this.style.fontSize='0'"/>

        <!-- Hover Info -->
        <div class="hover-info">
          <p class="text-[10px] font-bold text-gold uppercase tracking-wider mb-0.5">{{ \App\Models\GalleryProduct::categoryLabel($product->category) }} · ${{ number_format($product->price,0) }}</p>
          <p class="text-white font-display font-bold text-sm leading-tight">{{ $product->name }}</p>
        </div>
      </div>
    </div>
    @endforeach
  </div>

  @if($products->isEmpty())
  <div class="text-center py-24 bg-white rounded-2xl border border-gray-100">
    <div class="text-6xl mb-4">🧥</div>
    <p class="text-gray-400">No products found. Run <code>php artisan db:seed</code></p>
  </div>
  @endif
</main>

<!-- FOOTER -->
<footer class="mt-16 pt-12 pb-0">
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
          @foreach([['Brand Story','brand-story'], ['Manufacturing','manufacturing'], ['Innovation Lab','innovation'], ['Certifications','certifications'], ['Global Projects','global-projects'],] as $item)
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

<div class="toast" id="toast">
  <img id="toast-img" src="" alt="" class="w-10 h-10 rounded-lg object-contain bg-white/10 hidden"/>
  <span id="toast-msg"></span>
</div>

<script>
const CSRF = document.querySelector('meta[name=csrf-token]')?.content||'';
function showToast(msg,img){
  const t=document.getElementById('toast'),m=document.getElementById('toast-msg'),i=document.getElementById('toast-img');
  m.textContent=msg;
  if(img){i.src=img;i.classList.remove('hidden')}else{i.classList.add('hidden')}
  t.classList.add('show');
  setTimeout(()=>t.classList.remove('show'),3000);
}
function updateBadge(n){
  const b=document.getElementById('cart-badge');
  b.textContent=n;b.classList.toggle('hidden',n==0);
}
(async()=>{try{const r=await fetch('/cart/count');const d=await r.json();if(d.count>0)updateBadge(d.count)}catch(e){}})();
</script>
</body>
</html>