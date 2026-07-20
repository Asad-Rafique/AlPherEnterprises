<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Customer Gallery — Titan Ball Industries')</title>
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
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet"/>

  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    html{scroll-behavior:smooth}
    body{background:#F4F1EA;font-family:'Inter',sans-serif;-webkit-font-smoothing:antialiased;color:#1B2035}
    .font-display{font-family:'DM Sans',sans-serif}

    .announce{background:#1B2035;color:rgba(255,255,255,.6);font-size:11.5px;letter-spacing:.04em;text-align:center;padding:7px 16px}
    .topbar{background:#fff;border-bottom:1px solid rgba(0,0,0,.08);position:sticky;top:0;z-index:200}
    .nav-link{font-size:13px;font-weight:500;color:#2C2C3A;transition:color.15s;text-decoration:none;border-bottom:2px solid transparent;padding-bottom:2px}
    .nav-link:hover,.nav-link.active{color:#C9972A;border-bottom-color:#C9972A}

    .badge-new    {background:#15803d;color:#fff}
    .badge-sale   {background:#dc2626;color:#fff}
    .badge-hot    {background:#C9972A;color:#fff}
    .badge-limited{background:#7c3aed;color:#fff}
    .badge-custom {background:#0369a1;color:#fff}

    .btn-navy{background:#1B2035;color:#fff;border:none;border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:700;letter-spacing:.03em;cursor:pointer;transition:background .15s;text-decoration:none;display:inline-flex;align-items:center;gap:7px;justify-content:center}
    .btn-navy:hover{background:#252D48}
    .btn-gold{background:linear-gradient(135deg,#C9972A,#E0AD3A);color:#fff;border:none;border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:700;letter-spacing:.02em;cursor:pointer;transition:filter .15s;text-decoration:none;display:inline-flex;align-items:center;gap:7px;justify-content:center}
    .btn-gold:hover{filter:brightness(1.08)}
    .btn-outline{background:transparent;color:#1B2035;border:1.5px solid rgba(0,0,0,.15);border-radius:10px;font-family:'DM Sans',sans-serif;font-weight:600;cursor:pointer;transition:all .15s;text-decoration:none;display:inline-flex;align-items:center;gap:7px;justify-content:center}
    .btn-outline:hover{border-color:#C9972A;color:#C9972A}

    /* Cart drawer */
    .cart-drawer{position:fixed;right:0;top:0;bottom:0;width:420px;max-width:100vw;background:#fff;z-index:9999;transform:translateX(100%);transition:transform .3s ease;box-shadow:-4px 0 32px rgba(0,0,0,.15)}
    .cart-drawer.open{transform:translateX(0)}
    .cart-overlay{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:9998;opacity:0;pointer-events:none;transition:opacity .3s}
    .cart-overlay.open{opacity:1;pointer-events:all}

    .toast{position:fixed;bottom:24px;right:24px;z-index:99999;background:#1B2035;color:#fff;padding:14px 20px;border-radius:12px;font-size:13px;font-weight:500;transform:translateY(80px);opacity:0;transition:all .3s;max-width:320px;border-left:3px solid #C9972A}
    .toast.show{transform:translateY(0);opacity:1}

    footer{background:#1B2035}

    ::-webkit-scrollbar{width:5px;height:5px}
    ::-webkit-scrollbar-track{background:#F4F1EA}
    ::-webkit-scrollbar-thumb{background:#d1c9b8;border-radius:3px}
  </style>
  @stack('head')
</head>
<body>

{{-- Announce --}}
<div class="announce">WORLDWIDE EXPORT &nbsp;·&nbsp; FIFA-GRADE MANUFACTURING &nbsp;·&nbsp; EN · USD &nbsp;&nbsp; +92 300 000 0000 &nbsp;&nbsp; export@titanballindustries.com</div>

{{-- Nav --}}
<header class="topbar">
  <div class="max-w-7xl mx-auto px-5 flex items-center justify-between h-14 gap-5">
    <a href="/" class="flex items-center gap-2.5 shrink-0">
      <div class="w-8 h-8 bg-navy rounded-lg flex items-center justify-center">
        <span class="text-white font-display font-extrabold text-sm">T</span>
      </div>
      <div class="leading-tight">
        <span class="font-display font-extrabold text-navy text-[15px]">Titan Ball</span>
        <span class="text-gold font-display font-bold text-[15px]"> Industries</span>
      </div>
    </a>
    <nav class="hidden lg:flex items-center gap-5">
      <a href="/"              class="nav-link">Home</a>
      <a href="/shop"          class="nav-link">Shop</a>
      <a href="/customizer"    class="nav-link">Designer</a>
      <a href="/manufacturing" class="nav-link">Manufacturing</a>
      <a href="/oem"           class="nav-link">OEM &amp; Private Label</a>
      <a href="/bulk-orders"   class="nav-link">Bulk Orders</a>
      <a href="/case-studies"  class="nav-link">Case Studies</a>
      <a href="/gallery"       class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}">Gallery</a>
      <a href="/partners"      class="nav-link">Partners</a>
      <a href="/contact"       class="nav-link">Contact</a>
    </nav>
    <div class="flex items-center gap-2 shrink-0">
      <a href="/customizer" class="btn-gold px-4 py-2 text-xs uppercase tracking-wider">✦ Design Now</a>
      <button class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60" aria-label="Account">
        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
      </button>
      <button class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60" aria-label="Search">
        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
      </button>
      <button id="cart-btn" class="relative w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy" aria-label="Cart">
        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z"/></svg>
        <span id="cart-badge" class="absolute -top-1 -right-1 w-4.5 h-4.5 bg-gold rounded-full text-white text-[10px] font-bold flex items-center justify-center hidden min-w-[18px] min-h-[18px] px-1">0</span>
      </button>
    </div>
  </div>
</header>

@yield('content')

{{-- ═══ CART DRAWER ═══════════════════════════════════ --}}
<div class="cart-overlay" id="cart-overlay" onclick="closeCart()"></div>
<div class="cart-drawer" id="cart-drawer">
  <div class="flex flex-col h-full">
    <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
      <div>
        <h2 class="font-display font-bold text-navy text-lg">Your Cart</h2>
        <p class="text-xs text-gray-400 mt-0.5" id="cart-drawer-count">0 items</p>
      </div>
      <button onclick="closeCart()" class="w-9 h-9 rounded-full hover:bg-gray-100 flex items-center justify-center transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <div class="flex-1 overflow-y-auto px-6 py-4" id="cart-items-list">
      <div class="text-center py-16 text-gray-400" id="cart-empty-state">
        <div class="text-5xl mb-4">🛒</div>
        <p class="font-medium text-gray-500">Your cart is empty</p>
        <p class="text-sm mt-1">Add some footballs!</p>
      </div>
    </div>
    <div class="px-6 py-5 border-t border-gray-100 bg-gray-50/50" id="cart-footer" style="display:none">
      <div class="space-y-2 mb-4 text-sm">
        <div class="flex justify-between text-gray-500"><span>Subtotal</span><span id="cart-subtotal">$0.00</span></div>
        <div class="flex justify-between text-gray-500"><span>Shipping</span><span id="cart-shipping" class="text-green-600">Calculated at checkout</span></div>
        <div class="flex justify-between font-display font-bold text-navy text-base pt-2 border-t border-gray-200"><span>Total</span><span id="cart-total">$0.00</span></div>
      </div>
      <a href="{{ route('cart.index') }}" class="btn-navy w-full py-3.5 text-sm uppercase tracking-wider block text-center mb-3">View Full Cart</a>
      <button class="btn-gold w-full py-3.5 text-sm uppercase tracking-wider">Checkout →</button>
    </div>
  </div>
</div>

{{-- Toast --}}
<div class="toast" id="toast"><span id="toast-msg">Item added!</span></div>

{{-- ═══ FOOTER ═══════════════════════════════════════ --}}
<footer class="mt-16 pt-12 pb-0">
  <div class="max-w-7xl mx-auto px-5">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-10">
      <div>
        <div class="flex items-center gap-2 mb-4">
          <div class="w-8 h-8 bg-navy-light rounded-lg flex items-center justify-center"><span class="text-white font-display font-extrabold text-sm">T</span></div>
          <span class="font-display font-extrabold text-white text-base">Titan Ball <span class="text-gold">Industries</span></span>
        </div>
        <p class="text-white/40 text-sm leading-relaxed mb-5">International custom football manufacturer &amp; exporter. OEM, private label and bulk production for clubs, academies and sports brands in 40+ countries.</p>
        <div class="flex gap-2">
          @foreach(['ig','fb','li','yt'] as $s)
          <a href="#" class="w-8 h-8 rounded-full bg-white/8 hover:bg-gold flex items-center justify-center text-white/50 hover:text-white text-[10px] font-bold uppercase transition-colors">{{ $s }}</a>
          @endforeach
        </div>
      </div>
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">Products</h4>
        <ul class="space-y-2.5">
          @foreach(['Match Series','Training Series','Club Series','Academy Series','Premium Collection'] as $item)
          <li><a href="/shop" class="text-white/40 hover:text-white text-sm transition-colors">{{ $item }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">Business</h4>
        <ul class="space-y-2.5">
          @foreach(['Custom Designer','OEM & Private Label','Bulk Orders','Manufacturing','Partner Program'] as $item)
          <li><a href="#" class="text-white/40 hover:text-white text-sm transition-colors">{{ $item }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">Global Office</h4>
        <address class="not-italic text-white/40 text-sm space-y-2">
          <p>Titan Industrial Park,<br/>Sialkot, Pakistan</p>
          <p><a href="tel:+9230000000" class="hover:text-white transition-colors">+92 300 000 0000</a></p>
          <p><a href="mailto:export@titanballindustries.com" class="hover:text-white transition-colors">export@titanballindustries.com</a></p>
        </address>
      </div>
    </div>
    <div class="border-t border-white/8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
      <p class="text-white/30 text-xs">© {{ date('Y') }} Titan Ball Industries. All rights reserved.</p>
      <div class="flex gap-4">
        <a href="#" class="text-white/30 hover:text-white/60 text-xs">Crafted in Sialkot</a>
        <a href="#" class="text-white/30 hover:text-white/60 text-xs">Product Standards</a>
      </div>
    </div>
  </div>
</footer>

@stack('scripts')
<script>
const CSRF = document.querySelector('meta[name=csrf-token]')?.content || '';

// Cart Drawer
function openCart()  { document.getElementById('cart-drawer').classList.add('open'); document.getElementById('cart-overlay').classList.add('open'); }
function closeCart() { document.getElementById('cart-drawer').classList.remove('open'); document.getElementById('cart-overlay').classList.remove('open'); }
document.getElementById('cart-btn').addEventListener('click', openCart);

// Add to Cart (global, used by gallery + product page)
async function addToCart(productId, name, imgUrl, price) {
  try {
    const r = await fetch('/cart/add', {
      method: 'POST',
      headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': CSRF, Accept:'application/json' },
      body: JSON.stringify({ product_id: productId, quantity: 1 })
    });
    const d = await r.json();
    if (d.success) {
      updateBadge(d.cart_count);
      showToast(`<strong>${name}</strong> added to cart!`);
      addItemToDrawer(productId, name, imgUrl, price, d.cart_count);
      openCart();
    }
  } catch(e) { showToast('Something went wrong'); }
}

function addItemToDrawer(id, name, img, price, count) {
  const emptyEl  = document.getElementById('cart-empty-state');
  const listEl   = document.getElementById('cart-items-list');
  const footerEl = document.getElementById('cart-footer');
  const countEl  = document.getElementById('cart-drawer-count');

  emptyEl.style.display = 'none';
  footerEl.style.display = 'block';
  countEl.textContent = count + (count === 1 ? ' item' : ' items');

  const existingItem = listEl.querySelector(`[data-product-id="${id}"]`);
  if (existingItem) {
    const qtyEl = existingItem.querySelector('.item-qty');
    if (qtyEl) qtyEl.textContent = parseInt(qtyEl.textContent) + 1;
  } else {
    const div = document.createElement('div');
    div.setAttribute('data-product-id', id);
    div.className = 'flex items-center gap-3 py-3.5 border-b border-gray-50';
    div.innerHTML = `
      <div class="w-16 h-16 bg-gray-50 rounded-xl overflow-hidden shrink-0">
        <img src="${img}" alt="${name}" class="w-full h-full object-contain p-1"/>
      </div>
      <div class="flex-1 min-w-0">
        <p class="text-sm font-semibold text-navy truncate">${name}</p>
        <p class="text-xs text-gray-400 mt-0.5">Size 5 · PU Leather</p>
        <p class="text-sm font-bold text-navy mt-1">$${price}</p>
      </div>
      <div class="flex items-center gap-1 shrink-0">
        <span class="text-xs text-gray-400">Qty:</span>
        <span class="item-qty text-sm font-semibold">1</span>
      </div>
    `;
    listEl.insertBefore(div, emptyEl);
  }
}

function updateBadge(count) {
  const badge = document.getElementById('cart-badge');
  badge.textContent = count;
  badge.classList.toggle('hidden', count === 0);
}

// Load badge on page load
(async () => {
  try {
    const r = await fetch('/cart/count');
    const d = await r.json();
    if (d.count > 0) updateBadge(d.count);
  } catch(e) {}
})();

// Toast
function showToast(msg) {
  const toast = document.getElementById('toast');
  document.getElementById('toast-msg').innerHTML = msg;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 3000);
}
</script>
</body>
</html>
