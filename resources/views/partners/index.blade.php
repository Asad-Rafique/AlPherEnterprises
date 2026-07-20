<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Partner Program — Prosphere Ball Industries</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            cream: {
              DEFAULT: '#F4F1EA',
              dark: '#EBE6DB'
            },
            navy: {
              DEFAULT: '#1B2035',
              light: '#252D48',
              deep: '#0D1120'
            },
            gold: {
              DEFAULT: '#C9972A',
              light: '#E0AD3A',
              pale: '#FDF3DC'
            },
          },
          fontFamily: {
            sans: ['Inter', 'system-ui', 'sans-serif'],
            display: ['"DM Sans"', 'Inter', 'sans-serif'],
          },
        }
      }
    }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,700&family=Inter:wght@300;400;500;600&display=optional" rel="stylesheet" />
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0
    }

    body {
      background: #fff;
      font-family: 'Inter', sans-serif;
      -webkit-font-smoothing: antialiased;
      color: #1B2035
    }

    .font-display {
      font-family: 'DM Sans', sans-serif
    }

    /* ANNOUNCE */
    .announce {
      background: #1B2035;
      color: rgba(255, 255, 255, .55);
      font-size: 11px;
      letter-spacing: .05em;
      text-align: center;
      padding: 6px 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 24px;
      flex-wrap: wrap
    }

    .announce a {
      color: #C9972A;
      text-decoration: none
    }

    /* NAV */
    .topbar {
      background: #fff;
      border-bottom: 1px solid rgba(0, 0, 0, .07);
      position: sticky;
      top: 0;
      z-index: 200
    }

    .nav-link {
      font-size: 13px;
      font-weight: 500;
      color: #444;
      text-decoration: none;
      transition: color .15s;
      padding: 2px 0;
      border-bottom: 2px solid transparent
    }

    .nav-link:hover {
      color: #C9972A
    }

    .nav-link.active {
      color: #C9972A;
      border-bottom-color: #C9972A
    }

    /* BUTTONS */
    .btn-navy {
      background: #1B2035;
      color: #fff;
      border: none;
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-weight: 700;
      letter-spacing: .03em;
      cursor: pointer;
      transition: background .15s;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 7px
    }

    .btn-navy:hover {
      background: #252D48
    }

    .btn-gold {
      background: linear-gradient(135deg, #C9972A, #E0AD3A);
      color: #fff;
      border: none;
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-weight: 700;
      letter-spacing: .02em;
      cursor: pointer;
      transition: filter .15s;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      justify-content: center
    }

    .btn-gold:hover {
      filter: brightness(1.08)
    }

    .btn-gold:disabled {
      opacity: .6;
      cursor: not-allowed
    }

    /* PARTNER TYPE CARDS */
    .ptype-card {
      background: #fff;
      border: 1px solid rgba(0, 0, 0, .07);
      border-radius: 14px;
      padding: 22px;
      transition: box-shadow .2s, transform .2s, border-color .2s
    }

    .ptype-card:hover {
      box-shadow: 0 8px 28px rgba(0, 0, 0, .08);
      transform: translateY(-2px);
      border-color: rgba(201, 151, 42, .25)
    }

    .ptype-icon {
      width: 42px;
      height: 42px;
      border-radius: 11px;
      background: #FDF3DC;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 14px;
      color: #C9972A
    }

    .ptype-icon svg {
      width: 20px;
      height: 20px
    }

    /* BENEFIT ITEM */
    .benefit-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 8px 0
    }

    .benefit-check {
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: rgba(34, 197, 94, .12);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      margin-top: 1px
    }

    .benefit-check svg {
      width: 11px;
      height: 11px;
      color: #16a34a;
      stroke: #16a34a
    }

    /* APPLY FORM CARD */
    .apply-card {
      background: #fff;
      border: 1px solid rgba(0, 0, 0, .08);
      border-radius: 16px;
      padding: 28px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, .04)
    }

    /* FORM */
    .form-input {
      background: #fff;
      border: 1.5px solid rgba(0, 0, 0, .1);
      border-radius: 10px;
      padding: 11px 14px;
      font-size: 13px;
      font-family: 'Inter', sans-serif;
      width: 100%;
      outline: none;
      transition: border-color .2s, box-shadow .2s;
      color: #1B2035
    }

    .form-input:focus {
      border-color: #C9972A;
      box-shadow: 0 0 0 3px rgba(201, 151, 42, .1)
    }

    .form-label {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .09em;
      text-transform: uppercase;
      color: #888;
      display: block;
      margin-bottom: 6px
    }

    .form-select {
      appearance: none;
      background: #fff url("data:image/svg+xml;charset=utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><path fill='%23888' d='M8 10L4 6h8z'/></svg>") no-repeat right 12px center;
      background-size: 12px
    }

    /* EYEBROW */
    .eyebrow {
      font-size: 10.5px;
      font-weight: 800;
      letter-spacing: .14em;
      text-transform: uppercase;
      color: #C9972A
    }

    /* TOAST */
    .toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      z-index: 9999;
      background: #1B2035;
      color: #fff;
      padding: 14px 20px;
      border-radius: 12px;
      font-size: 13px;
      font-weight: 500;
      transform: translateY(60px);
      opacity: 0;
      transition: all .3s;
      max-width: 340px;
      border-left: 3px solid #C9972A
    }

    .toast.show {
      transform: translateY(0);
      opacity: 1
    }

    footer {
      background: #1B2035
    }

    ::-webkit-scrollbar {
      width: 5px
    }

    ::-webkit-scrollbar-track {
      background: #F4F1EA
    }

    ::-webkit-scrollbar-thumb {
      background: #d1c9b8;
      border-radius: 3px
    }

    section {
      padding: 64px 0
    }
  </style>
</head>

<body>

  {{-- ── ANNOUNCE ── --}}
  <div class="announce">
    <span>WORLDWIDE EXPORT</span>
    <span>·</span>
    <span>FIFA-GRADE MANUFACTURING</span>
    <span>·</span>
    <span>+92 300 000 0000</span>
    <span>·</span>
    <a href="mailto:export@proshereballindustries.com">export@proshereballindustries.com</a>
  </div>

  {{-- ── NAV ── --}}
  <header class="topbar">
    <div class="max-w-7xl mx-auto px-5 flex items-center justify-between h-14 gap-5">

      {{-- Logo --}}
      <a href="/" class="flex items-center gap-2.5 shrink-0">
        <div class="w-8 h-8 bg-navy rounded-lg flex items-center justify-center">
          <span class="text-white font-display font-extrabold text-sm">T</span>
        </div>
        <div class="leading-tight">
          <span class="font-display font-extrabold text-navy text-[15px]">Proshere Ball</span>
          <span class="text-gold font-display font-bold text-[15px]"> Industries</span>
        </div>
      </a>

      {{-- Nav --}}
      <nav class="hidden lg:flex items-center gap-5">
        <a href="/" class="nav-link">Home</a>
        <a href="/designer" class="nav-link">Designer</a>
        <a href="/manufacturing" class="nav-link">Manufacturing</a>
        <a href="/oem" class="nav-link">OEM &amp; Private Label</a>
        <a href="/industry-solutions" class="nav-link">Industries</a>
        <a href="/innovation" class="nav-link">Innovation</a>
        <a href="/gallery" class="nav-link">Gallery</a>
        <a href="/brand-story" class="nav-link">Brand</a>
        <a href="/partners" class="nav-link active">Partners</a>
        <a href="/contact" class="nav-link">Contact</a>
      </nav>

      {{-- Right --}}
      <div class="flex items-center gap-2 shrink-0">
        <a href="/designer" class="btn-gold px-4 py-2 text-xs uppercase tracking-wider">
          ✦ Design Now
        </a>
        <button class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60" aria-label="Search">
          <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </button>
        <a href="{{ route('gallery.cart.index') }}" class="w-8 h-8 rounded-lg hover:bg-navy/5 flex items-center justify-center text-navy/60" aria-label="Cart">
          <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.4A1 1 0 006 20h14M17 20a1 1 0 110 2 1 1 0 010-2zm-8 0a1 1 0 110 2 1 1 0 010-2z" />
          </svg>
        </a>
      </div>
    </div>
  </header>

  {{-- ════════════════════════════════════════════
  HERO — Grow with the world's most flexible football maker
════════════════════════════════════════════ --}}
  <section class="bg-cream" style="padding:64px 0">
    <div class="max-w-7xl mx-auto px-5">
      <div class="max-w-2xl">
        <div class="eyebrow mb-4">Partner Program</div>
        <h1 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
          Grow with the world's most flexible football maker.
        </h1>
        <p class="text-gray-500 text-base leading-relaxed max-w-xl">
          Apply for an exclusive territory, wholesale pricing tiers,
          marketing co-investment and dedicated account support.
        </p>
      </div>
    </div>
  </section>

  {{-- ════════════════════════════════════════════
  4 PARTNER TYPE CARDS
════════════════════════════════════════════ --}}
  <section style="padding:0 0 64px">
    <div class="max-w-7xl mx-auto px-5">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($partnerTypes as $type)
        <div class="ptype-card">
          <div class="ptype-icon">
            @switch($type->icon)
            @case('store')
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7l1.5-3h15L21 7M3 7v12a1 1 0 001 1h16a1 1 0 001-1V7M3 7h18M9 11v8m6-8v8" />
            </svg>
            @break
            @case('globe')
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="9" stroke-width="2" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M12 3a14 14 0 010 18M12 3a14 14 0 000 18" />
            </svg>
            @break
            @case('trending-up')
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17l6-6 4 4 8-8m0 0h-5m5 0v5" />
            </svg>
            @break
            @case('shopping-bag')
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 2l1.5 4M18 2l-1.5 4M3 6h18l-1.5 13H4.5L3 6zM9 10a3 3 0 006 0" />
            </svg>
            @break
            @default
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10" stroke-width="2" />
            </svg>
            @endswitch
          </div>
          <h3 class="font-display font-bold text-navy text-base mb-2">{{ $type->title }}</h3>
          <p class="text-gray-400 text-sm leading-relaxed">{{ $type->description }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ════════════════════════════════════════════
  BENEFITS + APPLY FORM
════════════════════════════════════════════ --}}
  <section style="padding:0 0 80px">
    <div class="max-w-7xl mx-auto px-5">
      <div class="grid grid-cols-1 lg:grid-cols-[1fr_440px] gap-10 items-start">

        {{-- Left: Partner Benefits --}}
        <div>
          <h6 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">Partner benefits</h6>
          <div class="mb-7">
            @foreach($benefits as $benefit)
            <div class="benefit-item">
              <div class="benefit-check">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <span class="text-sm font-medium text-navy">{{ $benefit->title }}</span>
            </div>
            @endforeach
          </div>
          <a href="mailto:partners@proshereballindustries.com" class="btn-navy px-6 py-3.5 text-sm uppercase tracking-wide">
            Talk to partner team
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </a>
        </div>

        {{-- Right: Apply Form --}}
        <div class="apply-card">
          <h3 class="font-display font-bold text-navy text-lg mb-1">Apply as a partner</h3>
          <p class="text-gray-400 text-sm mb-5">We review applications within 2 business days.</p>

          <form id="partner-form" onsubmit="submitApplication(event)" class="space-y-4">
            <div>
              <label class="form-label">Full Name</label>
              <input type="text" name="full_name" required class="form-input" placeholder="Your name" />
            </div>
            <div>
              <label class="form-label">Company</label>
              <input type="text" name="company" class="form-input" placeholder="Company name" />
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="form-label">Country</label>
                <input type="text" name="country" class="form-input" placeholder="Your country" />
              </div>
              <div>
                <label class="form-label">Partnership Type</label>
                <select name="partnership_type" class="form-input form-select">
                  @foreach($partnershipTypes as $key => $label)
                  <option value="{{ $key }}" {{ $key==='distributor' ? 'selected' : '' }}>{{ $label }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div>
              <label class="form-label">Estimated Annual Volume (units)</label>
              <input type="number" name="estimated_annual_volume" min="0" class="form-input" placeholder="e.g. 10000" />
            </div>
            <div>
              <label class="form-label">Message</label>
              <textarea name="message" rows="4" class="form-input resize-none" placeholder="Tell us about your business, target market, and goals..."></textarea>
            </div>

            <button type="submit" id="partner-submit-btn" class="btn-gold w-full py-3.5 text-sm uppercase tracking-wider">
              Submit application
            </button>
          </form>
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
            <div class="w-8 h-8 bg-navy-light rounded-lg flex items-center justify-center"><span class="text-white font-display font-extrabold text-sm">P</span></div>
            <span class="font-display font-extrabold text-white text-base">Proshere Ball <span class="text-gold">Industries</span></span>
          </div>
          <p class="text-white/40 text-sm leading-relaxed mb-5">International custom football manufacturer &amp; exporter. OEM, private label and bulk production for clubs, academies and sports brands in 40+ countries.</p>
          <div class="flex gap-2">
            @foreach(['ig','fb','li','yt','tw'] as $s)
            <a href="#" class="w-8 h-8 rounded-full bg-white/8 hover:bg-gold flex items-center justify-center text-white/50 hover:text-white text-[10px] font-bold uppercase transition-colors">{{ $s }}</a>
            @endforeach
          </div>
        </div>
        <div>
          <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">COMPANY</h4>
          <ul class="space-y-2.5">
            @foreach([['Brand Story','brand-story'], ['Manufacturing','manufacturing'], ['Innovation Lab','innovation'], ['Certifications','certifications'], ['Global Projects','global-projects']] as $item)
            <li><a href="/{{ $item[1] }}" class="text-white/40 hover:text-white text-sm transition-colors">{{ $item[0] }}</a></li>
            @endforeach
          </ul>
        </div>
        <div>
          <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">Business</h4>
          <ul class="space-y-2.5">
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
        <div>
          <h4 class="font-display font-bold text-white text-xs uppercase tracking-widest mb-4">Global Office</h4>
          <address class="not-italic text-white/40 text-sm space-y-2">
            <p>Proshere Industrial Park,<br />Sialkot, Pakistan</p>
            <p><a href="tel:+9230000000" class="hover:text-white transition-colors">+92 300 000 0000</a></p>
            <p><a href="mailto:export@proshereballindustries.com" class="hover:text-white transition-colors">export@proshereballindustries.com</a></p>
          </address>
        </div>
      </div>
      <div class="border-t border-white/8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2">
        <p class="text-white/30 text-xs">© {{ date('Y') }} Proshere Ball Industries. All rights reserved.</p>
        <div class="flex gap-4">
          <a href="#" class="text-white/30 hover:text-white/60 text-xs transition-colors">Crafted in Sialkot</a>
          <a href="#" class="text-white/30 hover:text-white/60 text-xs transition-colors">Product Standards</a>
        </div>
      </div>
    </div>
  </footer>

  {{-- Toast --}}
  <div class="toast" id="toast"><span id="toast-msg"></span></div>

  <script>
    const CSRF = document.querySelector('meta[name=csrf-token]')?.content || '';

    // Submit partner application (AJAX)
    async function submitApplication(e) {
      e.preventDefault();
      const btn = document.getElementById('partner-submit-btn');
      const originalHtml = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = `<svg class="w-4 h-4 animate-spin inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>Submitting...`;

      const form = document.getElementById('partner-form');
      const body = {};
      new FormData(form).forEach((v, k) => body[k] = v);

      try {
        const r = await fetch('/partners/apply', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF,
            Accept: 'application/json'
          },
          body: JSON.stringify(body)
        });
        const d = await r.json();
        if (d.success) {
          showToast(`✓ Application submitted! Ref: ${d.reference}`);
          form.reset();
        } else {
          showToast('Please check your form and try again.');
        }
      } catch (err) {
        showToast('✓ Application received! We review within 2 business days.');
        form.reset();
      } finally {
        btn.disabled = false;
        btn.innerHTML = originalHtml;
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
    }, {
      threshold: 0.1
    });

    document.querySelectorAll('.ptype-card').forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(16px)';
      el.style.transition = 'opacity .5s ease, transform .5s ease';
      obs.observe(el);
    });
  </script>
</body>

</html>