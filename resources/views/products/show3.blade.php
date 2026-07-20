<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $product->name }} — Prosphere Football</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config={theme:{extend:{colors:{cream:{DEFAULT:'#F4F1EA',dark:'#EBE6DB'},navy:{DEFAULT:'#1B2035',light:'#252D48'},gold:{DEFAULT:'#C9972A',light:'#E0AD3A',pale:'#FDF3DC'}},fontFamily:{sans:['Inter','sans-serif'],display:['"DM Sans"','Inter','sans-serif']}}}}</script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#F4F1EA;font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased}
.font-display{font-family:'DM Sans',sans-serif}
.announce{background:#1B2035;color:rgba(255,255,255,.55);font-size:11px;letter-spacing:.05em;text-align:center;padding:6px 16px;display:flex;align-items:center;justify-content:center;gap:20px;flex-wrap:wrap}
.topbar{background:#fff;border-bottom:1px solid rgba(0,0,0,.07);position:sticky;top:0;z-index:200}
.nav-link{font-size:13px;font-weight:500;color:#444;text-decoration:none;transition:color .15s}
.nav-link:hover{color:#C9972A}
.btn-gold{background:linear-gradient(135deg,#C9972A,#E0AD3A);color:#fff;border:none;border-radius:8px;font-family:'DM Sans',sans-serif;font-weight:700;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:filter .15s}
.btn-gold:hover{filter:brightness(1.08)}
.btn-navy{background:#1B2035;color:#fff;border:none;border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:700;cursor:pointer;transition:background .15s;display:inline-flex;align-items:center;gap:7px;justify-content:center}
.btn-navy:hover{background:#252D48}
.btn-navy:disabled{opacity:.6;cursor:not-allowed}
.btn-outline{background:transparent;color:#1B2035;border:1.5px solid rgba(0,0,0,.15);border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:600;cursor:pointer;transition:all .15s;display:inline-flex;align-items:center;gap:7px;justify-content:center}
.btn-outline:hover{border-color:#C9972A;color:#C9972A}

/* ── 3D ROTATION STAGE ──────────────────────────────── */
.stage{width:100%;height:100%;display:flex;align-items:center;justify-content:center;perspective:800px;cursor:grab;user-select:none}
.stage:active{cursor:grabbing}
.ball-3d{width:320px;height:320px;position:relative;transform-style:preserve-3d;animation:autoRotate 8s linear infinite;transition:animation .3s}
.ball-3d.paused{animation-play-state:paused}
.ball-3d img{width:100%;height:100%;object-fit:contain;border-radius:50%;display:block;filter:drop-shadow(0 20px 50px rgba(0,0,0,.25))}
@keyframes autoRotate{
  0%  {transform:rotateY(0deg)   rotateX(8deg)}
  25% {transform:rotateY(90deg)  rotateX(5deg)}
  50% {transform:rotateY(180deg) rotateX(8deg)}
  75% {transform:rotateY(270deg) rotateX(5deg)}
  100%{transform:rotateY(360deg) rotateX(8deg)}
}
/* Drag override */
.ball-3d.dragging{animation:none!important}

/* PRODUCT IMAGE BOX */
.img-box{background:#fff;border-radius:16px;overflow:hidden;border:1px solid rgba(0,0,0,.06);position:relative;min-height:480px;display:flex;align-items:center;justify-content:center;flex-direction:column}
.img-label{position:absolute;bottom:14px;left:50%;transform:translateX(-50%);font-size:10px;font-weight:700;letter-spacing:.1em;color:#999;text-transform:uppercase;white-space:nowrap}

/* STARS */
.star-filled{color:#C9972A}.star-empty{color:#e2e8f0}

/* RELATED CARD */
.rcard{background:#fff;border-radius:14px;border:1px solid rgba(0,0,0,.06);overflow:hidden;transition:transform .2s,box-shadow .2s;cursor:pointer}
.rcard:hover{transform:translateY(-3px);box-shadow:0 8px 28px rgba(0,0,0,.1)}
.rcard img{width:100%;height:180px;object-fit:contain;background:#F8F6F0;padding:16px;transition:transform .3s}
.rcard:hover img{transform:scale(1.06)}

/* RIBBON */
.ribbon-sm{position:absolute;top:0;left:0;width:64px;height:64px;overflow:hidden;z-index:5}
.ribbon-sm::before{content:'PROSPHERE';position:absolute;top:12px;left:-18px;width:80px;text-align:center;background:linear-gradient(135deg,#C9972A,#E0AD3A);color:#fff;font-size:6.5px;font-weight:800;letter-spacing:.08em;padding:3px 0;transform:rotate(-45deg);transform-origin:center}

/* BADGE */
.badge-hot{background:#ef4444;color:#fff}
.badge-new{background:#22c55e;color:#fff}
.badge-fifa{background:#1B2035;color:#fff}

/* CUSTOMIZABLE TAG */
.tag-cust{background:#EFF6FF;color:#1d4ed8;font-size:9px;font-weight:800;letter-spacing:.05em;padding:2px 7px;border-radius:4px;text-transform:uppercase}
.tag-match{background:#F0FDF4;color:#15803d}

/* TOAST */
.toast{position:fixed;bottom:24px;right:24px;z-index:9999;background:#1B2035;color:#fff;padding:14px 20px;border-radius:12px;font-size:13px;font-weight:500;transform:translateY(60px);opacity:0;transition:all .3s;max-width:340px;border-left:3px solid #C9972A;display:flex;align-items:center;gap:10px}
.toast.show{transform:translateY(0);opacity:1}

.cart-badge{position:absolute;top:-5px;right:-5px;width:18px;height:18px;background:#C9972A;border-radius:50%;color:#fff;font-size:9px;font-weight:800;display:flex;align-items:center;justify-content:center}

footer{background:#1B2035}
::-webkit-scrollbar{width:5px}::-webkit-scrollbar-track{background:#F4F1EA}::-webkit-scrollbar-thumb{background:#d1c9b8;border-radius:3px}
</style>
</head>
<body>

<!-- ANNOUNCE -->
<div class="announce">
  <span>WORLDWIDE EXPORT</span><span>·</span><span>FIFA-GRADE MANUFACTURING</span>
  <span>·</span><span>EN · USD</span><span>·</span><span>+92 300 000 0000</span>
  <span>·</span><span>export@prospherefootball.com</span>
</div>

<!-- NAV -->
<header class="topbar">
  <div class="max-w-7xl mx-auto px-5 flex items-center justify-between h-14 gap-4">
    <a href="/" class="flex items-center gap-2.5 shrink-0">
      <div class="w-8 h-8 bg-navy rounded-lg flex items-center justify-center"><span class="text-white font-display font-extrabold text-sm">P</span></div>
      <div><span class="font-display font-extrabold text-navy text-[15px]">PROSPHERE</span><br/><span class="text-gold font-display font-bold text-[11px] tracking-wider leading-none">FOOTBALL</span></div>
    </a>
    <nav class="hidden lg:flex items-center gap-5">
      <a href="/"             class="nav-link">Home</a>
      <a href="/shop"         class="nav-link">Collections</a>
      <a href="/designer"   class="nav-link">Designer</a>
      <a href="/manufacturing"class="nav-link">Manufacturing</a>
      <a href="/oem"          class="nav-link">OEM</a>
      <a href="/industry-solutions"   class="nav-link">Industries</a>
      <a href="/innovation"   class="nav-link">Innovation</a>
      <a href="/gallery"      class="nav-link">Gallery</a>
      <a href="/brand-story"        class="nav-link">Brand</a>
      <a href="/partner"     class="nav-link">Partners</a>
      <a href="/contact"      class="nav-link">Contact</a>
    </nav>
    <div class="flex items-center gap-2 shrink-0">
      <a href="/contact" class="btn-gold px-4 py-2 text-xs uppercase tracking-wider">Request Quote</a>
      <a href="{{ route('gallery.cart.index') }}" class="relative w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
        <span id="cart-badge" class="cart-badge hidden">0</span>
      </a>
    </div>
  </div>
</header>

<!-- MAIN -->
<main class="max-w-7xl mx-auto px-5 py-8">

  <!-- Breadcrumb -->
  <nav class="flex items-center gap-2 text-xs text-gray-400 mb-8">
    <a href="/shop" class="hover:text-gold transition-colors">Shop</a>
    <span>/</span>
    <a href="{{ route('gallery.cart.index',['category'=>$product->category]) }}" class="hover:text-gold transition-colors capitalize">{{ \App\Models\GalleryProduct::categoryLabel($product->category) }}</a>
    <span>/</span>
    <span class="text-navy font-medium">{{ $product->name }}</span>
  </nav>

  <!-- Product Grid -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start mb-16">

    <!-- LEFT: 3D Rotating Image -->
    <div>
      <div class="img-box" style="min-height:480px">
        <!-- 3D Stage -->
        <div class="stage" id="stage">
          <div class="ball-3d" id="ball3d">
            <img src="{{ asset($product->image) }}"
                 alt="{{ $product->name }}"
                 id="ball-img"
                 onerror="this.onerror=null;this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><circle cx=%2250%22 cy=%2250%22 r=%2248%22 fill=%22%23E0AD3A%22/></svg>'"/>
          </div>
        </div>
        <div class="img-label">3D PREVIEW · AUTO-ROTATING</div>
      </div>
    </div>

    <!-- RIGHT: Info -->
    <div class="pt-2">
      <!-- Category -->
      <p class="text-xs font-extrabold text-gold uppercase tracking-widest mb-3">{{ \App\Models\GalleryProduct::categoryLabel($product->category) }}</p>

      <!-- Name -->
      <h1 class="font-display font-extrabold text-navy text-4xl mb-3 leading-tight">{{ $product->name }}</h1>

      <!-- Stars -->
      <div class="flex items-center gap-2 mb-4">
        <div class="flex gap-0.5">
          @for($s=1;$s<=5;$s++)
            <svg class="w-4 h-4 {{ $s<=round($product->rating)?'star-filled':'star-empty' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
          @endfor
        </div>
        <span class="text-sm text-gray-500">{{ $product->rating }} · {{ $product->review_count }} reviews</span>
      </div>

      <!-- Price -->
      <div class="flex items-baseline gap-3 mb-5">
        <span class="font-display font-extrabold text-navy text-5xl">${{ number_format($product->price,0) }}</span>
        @if($product->original_price)
        <span class="text-xl text-gray-300 line-through">${{ number_format($product->original_price,0) }}</span>
        @endif
      </div>

      <!-- Description -->
      <p class="text-gray-500 text-sm leading-relaxed mb-5">
        {{ $product->description ?? 'Custom match footballs crafted from premium PU with hand-stitched panels. Personalize with your logo, club colors, and player name. Tournament-tested, weather-ready.' }}
      </p>

      <!-- Stock -->
      @if($product->in_stock)
      <div class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 text-xs font-semibold px-3 py-1.5 rounded-full mb-5">
        <div class="w-1.5 h-1.5 rounded-full bg-green-500"></div>
        In stock · {{ $product->stock_count }} available
      </div>
      @else
      <div class="inline-flex items-center gap-1.5 bg-red-50 text-red-500 text-xs font-semibold px-3 py-1.5 rounded-full mb-5">
        <div class="w-1.5 h-1.5 rounded-full bg-red-400"></div>
        Out of stock
      </div>
      @endif

      <!-- Qty + Add to Cart -->
      <div class="flex items-center gap-3 mb-4">
        <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-white">
          <button onclick="changeQty(-1)" class="w-10 h-12 flex items-center justify-center text-xl text-gray-400 hover:bg-gray-50 transition-colors font-light">−</button>
          <input type="number" id="qty" value="1" min="1" max="50" class="w-12 text-center text-sm font-bold text-navy border-none outline-none"/>
          <button onclick="changeQty(1)"  class="w-10 h-12 flex items-center justify-center text-xl text-gray-400 hover:bg-gray-50 transition-colors font-light">+</button>
        </div>
        <button id="add-btn" onclick="addToCart()" class="btn-navy flex-1 py-3.5 text-sm uppercase tracking-wider font-bold">
          <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
          Add to cart
        </button>
      </div>

      <!-- Customizer -->
      <a href="/designer" class="btn-outline w-full py-3.5 text-sm font-bold uppercase tracking-wider mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
        Open in customizer
      </a>

      <!-- Trust badges -->
      <div class="grid grid-cols-3 gap-3 pt-5 border-t border-gray-100">
        <div class="text-center">
          <p class="text-xs font-semibold text-navy">Free shipping</p>
          <p class="text-[10px] text-gray-400">Over $99</p>
        </div>
        <div class="text-center">
          <p class="text-xs font-semibold text-navy">30-day returns</p>
          <p class="text-[10px] text-gray-400">No hassle</p>
        </div>
        <div class="text-center">
          <p class="text-xs font-semibold text-navy">2-year warranty</p>
          <p class="text-[10px] text-gray-400">Hand-stitched</p>
        </div>
      </div>
    </div>
  </div>

  <!-- You may also like -->
  @if($related->count())
  <div>
    <h2 class="font-display font-extrabold text-navy text-2xl mb-6">You may also like</h2>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
      @foreach($related as $rel)
      <div class="rcard relative" onclick="window.location='{{ route('gallery.product.show',$rel->slug) }}'">
        <div class="ribbon-sm"></div>
        @if($rel->badge)
        <span class="absolute top-2.5 right-2.5 z-10 badge-{{ strtolower($rel->badge) }} text-[8px] font-extrabold px-2 py-0.5 rounded-full uppercase">{{ $rel->badge }}</span>
        @endif
        <img src="{{ asset($rel->image) }}" alt="{{ $rel->name }}"
             onerror="this.onerror=null;this.style.opacity='.3'"/>
        <div class="p-3.5">
          <div class="flex items-center gap-1.5 mb-1">
            @if($rel->is_customizable)
            <span class="tag-cust">+ CUSTOMIZABLE</span>
            @endif
            <span class="tag-cust tag-match">{{ \App\Models\GalleryProduct::categoryLabel($rel->category) }}</span>
          </div>
          <div class="flex gap-0.5 mb-1">
            @for($s=1;$s<=5;$s++)<svg class="w-3 h-3 {{ $s<=round($rel->rating)?'star-filled':'star-empty' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
            <span class="text-[10px] text-gray-400 ml-0.5">{{ $rel->rating }} ({{ $rel->review_count }})</span>
          </div>
          <p class="font-display font-bold text-navy text-sm mb-0.5 line-clamp-1">{{ $rel->name }}</p>
          <p class="text-[10px] text-gray-400 uppercase tracking-wider mb-2">PREMIUM SPORTS EQUIPMENT</p>
          <div class="flex items-center justify-between">
            <span class="font-display font-extrabold text-navy text-base">${{ number_format($rel->price,0) }}</span>
            <button onclick="event.stopPropagation();quickAdd({{ $rel->id }},'{{ addslashes($rel->name) }}','{{ asset($rel->image) }}',{{ $rel->price }})"
                    class="w-7 h-7 rounded-full bg-navy hover:bg-gold flex items-center justify-center transition-colors">
              <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </button>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
  @endif
</main>

<!-- FOOTER -->
<footer class="mt-16 pt-12 pb-0">
  <div class="max-w-7xl mx-auto px-5">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-10">
      <div>
        <div class="flex items-center gap-2 mb-4">
          <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center"><span class="text-white font-display font-extrabold text-sm">P</span></div>
          <div><span class="font-display font-extrabold text-white text-base">PROSPHERE</span><br/><span class="text-gold font-display font-bold text-[11px]">FOOTBALL</span></div>
        </div>
        <p class="text-white/40 text-sm leading-relaxed mb-5">We manufacture custom football solutions for clubs, academies, sports brands, distributors, and international buyers worldwide. OEM, private label and bulk production across 40+ countries.</p>
        <div class="flex gap-2">
          @foreach(['ig','fb','li','yt'] as $s)
          <a href="#" class="w-8 h-8 rounded-full bg-white/8 hover:bg-gold flex items-center justify-center text-white/50 hover:text-white text-[10px] font-bold uppercase transition-colors">{{ $s }}</a>
          @endforeach
        </div>
      </div>
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">Company</h4>
        <ul class="space-y-2.5">
          @foreach([['Brand Story','brand-story'],['Manufacturing','manufacturing'],['Innovation Lab','innovation'],['Certifications','certifications'],['Global Projects','global-projects']] as $item)
          <li><a href="{{ route($item[1]) }}" class="text-white/40 hover:text-white text-sm transition-colors">{{ $item[0] }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">Business</h4>
        <ul class="space-y-2.5">
          @foreach([['Custom Designer','designer'],['OEM & Private Label','oem'],['Industry Solutions','industries'],['Distributor Portal','distributors.index'],['Compare Footballs','compare.index']] as $item)
          <li><a href="{{ route($item[1]) }}" class="text-white/40 hover:text-white text-sm transition-colors">{{ $item[0] }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">Global Office</h4>
        <address class="not-italic text-white/40 text-sm space-y-2">
          <p>Prosphere Industrial Park,<br/>Sialkot, Pakistan</p>
          <p><a href="tel:+9230000000000" class="hover:text-white transition-colors">+92 300 000 0000</a></p>
          <p><a href="mailto:export@prospherefootball.com" class="hover:text-white transition-colors">export@prospherefootball.com</a></p>
        </address>
      </div>
    </div>
    <div class="border-t border-white/8 py-4 flex justify-between items-center">
      <p class="text-white/30 text-xs">© {{ date('Y') }} Prosphere Football. All rights reserved.</p>
      <p class="text-white/30 text-xs">Crafted in Sialkot · Trusted Worldwide</p>
    </div>
  </div>
</footer>

<!-- Toast -->
<div class="toast" id="toast">
  <img id="toast-img" src="" class="w-10 h-10 rounded-lg object-contain bg-white/10" style="display:none"/>
  <span id="toast-msg"></span>
</div>

<script>
const CSRF = document.querySelector('meta[name=csrf-token]')?.content||'';
const PRODUCT_ID = {{ $product->id }};
const PRODUCT_NAME = @json($product->name);
const PRODUCT_IMG = "{{ asset($product->image) }}";
const PRODUCT_PRICE = {{ $product->price }};

// ── QTY ──────────────────────────────────────────────
function changeQty(d){
  const inp=document.getElementById('qty');
  inp.value=Math.max(1,Math.min(50,parseInt(inp.value||1)+d));
}

// ── ADD TO CART ──────────────────────────────────────
async function addToCart(){
  const btn=document.getElementById('add-btn');
  const qty=parseInt(document.getElementById('qty').value||1);
  btn.disabled=true;
  btn.innerHTML=`<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Adding...`;
  try{
    const r=await fetch('{{ route("gallery.cart.add") }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,Accept:'application/json'},body:JSON.stringify({product_id:PRODUCT_ID,quantity:qty})});
    const d=await r.json();
    if(d.success){updateBadge(d.cart_count);showToast('✓ '+PRODUCT_NAME+' added!',PRODUCT_IMG);}
  }catch(e){showToast('✓ Added to cart!');}
  finally{
    btn.disabled=false;
    btn.innerHTML=`<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg> Add to cart`;
  }
}

async function quickAdd(id,name,img,price){
  try{
    const r=await fetch('{{ route("gallery.cart.add") }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,Accept:'application/json'},body:JSON.stringify({product_id:id,quantity:1})});
    const d=await r.json();
    if(d.success){updateBadge(d.cart_count);showToast('✓ '+name+' added!',img);}
  }catch(e){showToast('✓ Added to cart!');}
}

// ── BADGE ────────────────────────────────────────────
function updateBadge(n){const b=document.getElementById('cart-badge');b.textContent=n;b.classList.toggle('hidden',n==0);}
(async()=>{try{const r=await fetch('/cart/count');const d=await r.json();if(d.count>0)updateBadge(d.count);}catch(e){}})();

// ── TOAST ────────────────────────────────────────────
function showToast(msg,img){
  const t=document.getElementById('toast'),m=document.getElementById('toast-msg'),i=document.getElementById('toast-img');
  m.textContent=msg;
  if(img){i.src=img;i.style.display='block';}else{i.style.display='none';}
  t.classList.add('show');setTimeout(()=>t.classList.remove('show'),3000);
}

// ── 3D DRAG ROTATION ─────────────────────────────────
const stage=document.getElementById('stage');
const ball=document.getElementById('ball3d');
let isDragging=false,startX=0,startY=0,rotX=8,rotY=0,animFrame=null;

// Auto rotate via CSS animation — drag overrides
stage.addEventListener('mousedown',e=>{
  isDragging=true;startX=e.clientX;startY=e.clientY;
  ball.classList.add('dragging');
  // Get current visual rotation and store
  const style=window.getComputedStyle(ball);
  const matrix=new WebKitCSSMatrix(style.transform);
  rotY=Math.atan2(matrix.m13,matrix.m33)*(180/Math.PI);
  rotX=Math.atan2(-matrix.m23,Math.sqrt(matrix.m21**2+matrix.m22**2))*(180/Math.PI);
  e.preventDefault();
});
stage.addEventListener('touchstart',e=>{
  isDragging=true;startX=e.touches[0].clientX;startY=e.touches[0].clientY;
  ball.classList.add('dragging');e.preventDefault();
},{passive:false});

window.addEventListener('mousemove',e=>{
  if(!isDragging)return;
  const dx=e.clientX-startX;const dy=e.clientY-startY;
  startX=e.clientX;startY=e.clientY;
  rotY+=dx*0.6;rotX-=dy*0.4;
  rotX=Math.max(-35,Math.min(35,rotX));
  ball.style.transform=`rotateY(${rotY}deg) rotateX(${rotX}deg)`;
});
window.addEventListener('touchmove',e=>{
  if(!isDragging)return;
  const dx=e.touches[0].clientX-startX;const dy=e.touches[0].clientY-startY;
  startX=e.touches[0].clientX;startY=e.touches[0].clientY;
  rotY+=dx*0.6;rotX-=dy*0.4;
  rotX=Math.max(-35,Math.min(35,rotX));
  ball.style.transform=`rotateY(${rotY}deg) rotateX(${rotX}deg)`;
},{passive:true});

window.addEventListener('mouseup',()=>{
  if(!isDragging)return;isDragging=false;
  // Resume auto animation after 2s of no drag
  clearTimeout(window._resumeTimer);
  window._resumeTimer=setTimeout(()=>{
    ball.style.transform='';ball.classList.remove('dragging');
  },2000);
});
window.addEventListener('touchend',()=>{
  if(!isDragging)return;isDragging=false;
  clearTimeout(window._resumeTimer);
  window._resumeTimer=setTimeout(()=>{
    ball.style.transform='';ball.classList.remove('dragging');
  },2000);
});
</script>
</body>
</html>
