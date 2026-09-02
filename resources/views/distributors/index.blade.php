{{--
    Distributors & Franchise Portal page
    Color reference:
      Navy       #10203B  (header text, nav bar, footer, submit button)
      Gold       #D9A441  (accent text, badges, CTA button)
      Hero bg    #F1E8D6  (warm cream hero + form-section background)
      Input fill #FBF3E3  (form field background)
      Input brdr #E4D9BE
      Body text  #5C6470
      Border     #E7E9ED
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Distributors & Franchise Portal — Legacy Leather</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', 'Helvetica Neue', Arial, sans-serif; }
        /*header shine css*/
        h1, h2, h3, .font-display{ 
  font-weight: 900 !important; 
  letter-spacing: -0.02em;
  -webkit-text-stroke: 0.4px currentColor;
}

        /* ── ANIMATIONS ── */
        @keyframes fadeInUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)}}
        .hero-fade-1{animation:fadeInUp .7s cubic-bezier(.22,.68,0,1.01) .05s both}
        .hero-fade-2{animation:fadeInUp .7s cubic-bezier(.22,.68,0,1.01) .18s both}
        .hero-fade-3{animation:fadeInUp .7s cubic-bezier(.22,.68,0,1.01) .3s both}

        .reveal{opacity:0;transform:translateY(26px);transition:opacity .65s cubic-bezier(.22,.68,0,1.01),transform .65s cubic-bezier(.22,.68,0,1.01)}
        .reveal.visible{opacity:1;transform:translateY(0)}

        .feature-card{transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease}
        .feature-card:hover{transform:translateY(-5px);box-shadow:0 12px 32px rgba(0,0,0,.08);border-color:#D9A441}
        .feature-card .icon-box{transition:transform .25s ease,background .25s ease}
        .feature-card:hover .icon-box{transform:scale(1.1) rotate(-4deg)}

        .form-card{transition:box-shadow .3s ease}
        .form-card:hover{box-shadow:0 12px 36px rgba(0,0,0,.08)}

        .btn-submit-animated{position:relative;overflow:hidden;transition:transform .15s ease,box-shadow .2s ease}
        .btn-submit-animated:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(16,32,59,.25)}
        .btn-submit-animated:active{transform:translateY(0)}

        .form-input-anim{transition:border-color .2s ease,box-shadow .2s ease,transform .2s ease}
        .form-input-anim:focus{transform:translateY(-1px)}

        .nav-link-anim{position:relative}
        .nav-link-anim::after{content:'';position:absolute;left:0;bottom:-3px;width:0;height:1.5px;background:#D9A441;transition:width .25s ease}
        .nav-link-anim:hover::after{width:100%}

        @keyframes floatSlow{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
        .float-badge{animation:floatSlow 4s ease-in-out infinite}
    </style>
</head>
<body class="bg-white text-[#232B3B]">

    {{-- ===================== TOP UTILITY BAR ===================== --}}
    <div class="bg-[#10203B] text-gray-300 text-[11px]">
        <div class="max-w-7xl mx-auto px-6 py-1.5 flex items-center justify-between">
            <span class="tracking-wide">WORLDWIDE EXPORT &middot; PREMIUM LEATHER CRAFTSMANSHIP</span>
            <div class="flex items-center gap-5">
                <span>EN &middot; USD</span>
                <span>+92 300 000 0000</span>
                <span>export@legacyleather.com</span>
            </div>
        </div>
    </div>

    {{-- ===================== HEADER / NAV ===================== --}}
    <header class="bg-white border-b border-[#E7E9ED]">
        <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded bg-[#10203B] flex items-center justify-center text-[#D9A441] font-bold">L</div>
                <div class="leading-tight">
                    <div class="font-extrabold text-[#10203B] text-[15px]">
                        LEGACY <span class="text-[#D9A441]">LEATHER</span>
                    </div>
                    <div class="text-[10px] tracking-[0.15em] text-[#8A93A3] font-medium">GLOBAL CUSTOM MANUFACTURING</div>
                </div>
            </div>

            <nav class="hidden xl:flex items-center gap-5 text-[13px] font-medium text-[#232B3B]">
                <a href="{{ route('home') }}" class="nav-link-anim hover:text-[#D9A441]">Home</a>
                <a href="{{ route('inspiration') }}" class="nav-link-anim hover:text-[#D9A441]">Inspiration</a>
                <a href="{{ route('manufacturing') }}" class="nav-link-anim hover:text-[#D9A441]">Manufacturing</a>
                <a href="{{ route('oem') }}" class="nav-link-anim hover:text-[#D9A441]">OEM</a>
                <a href="{{ route('industries') }}" class="nav-link-anim hover:text-[#D9A441]">Industries</a>
                <a href="{{ route('innovation') }}" class="nav-link-anim hover:text-[#D9A441]">Innovation</a>
                <a href="{{ route('gallery') }}" class="nav-link-anim hover:text-[#D9A441]">Gallery</a>
                <a href="{{ route('brand-story') }}" class="nav-link-anim hover:text-[#D9A441]">Brand</a>
                <a href="{{ route('partner') }}" class="nav-link-anim hover:text-[#D9A441]">Partner</a>
                <a href="{{ route('contact') }}" class="nav-link-anim hover:text-[#D9A441]">Contact</a>
            </nav>

    {{-- Search — functional input toggle --}}
    <div class="relative">
        <button onclick="document.getElementById('search-box').classList.toggle('hidden')" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-gray-600" aria-label="Search">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </button>
        <div id="search-box" class="hidden absolute right-0 top-10 bg-white border border-[#E7E9ED] rounded-lg shadow-lg p-2 z-50">
            <input type="text" placeholder="Search jackets..." class="w-56 px-3 py-2 text-sm border border-[#E7E9ED] rounded outline-none focus:border-[#D9A441]" onkeydown="if(event.key==='Enter'){window.location.href='/gallery?search='+encodeURIComponent(this.value)}"/>
</div>
</div>




    </header>

    {{-- ===================== HERO ===================== --}}
    <section class="bg-[#F1E8D6]">
        <div class="max-w-7xl mx-auto px-6 pt-12 pb-14">
            <p class="text-[11px] tracking-[0.2em] font-semibold text-[#D9A441] mb-3 hero-fade-1 float-badge">
                DISTRIBUTORS &amp; FRANCHISE PORTAL
            </p>
            <h1 style="" class="font-display font-black text-[#10203B] text-3xl md:text-4xl leading-tight hero-fade-2">
                Build a <span class="text-[#D9A441]">Legacy Leather</span> territory in your market.
            </h1>
            <p class="mt-4 text-sm md:text-base text-[#5C6470] max-w-xl leading-relaxed hero-fade-3">
                Distributor registration, exclusive territory rights, wholesale catalog access
                and a co-branded marketing kit — everything you need to scale Legacy Leather in
                your country.
            </p>
        </div>
    </section>

    {{-- ===================== PROGRAM FEATURE CARDS ===================== --}}
    <section class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($features as $feature)
                <div class="feature-card reveal border border-[#E7E9ED] rounded-lg p-5">
                    <div class="icon-box w-9 h-9 rounded flex items-center justify-center bg-[#D9A441] text-white text-base mb-4">
                        {{ $feature->icon }}
                    </div>
                    <h3 class="font-bold text-[#10203B] text-[15px] mb-1.5">
                        {{ $feature->title }}
                    </h3>
                    <p class="text-[13px] text-[#5C6470] leading-relaxed">
                        {{ $feature->description }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===================== DISTRIBUTOR APPLICATION FORM ===================== --}}
    <section class="bg-[#F1E8D6] py-16">
        <div class="max-w-2xl mx-auto px-6">
            <h2 class="reveal font-extrabold text-[#10203B] text-2xl mb-1">Distributor application</h2>
            <p class="reveal text-[#5C6470] text-sm mb-6">Our team responds within 2 business days.</p>

            @if (session('status'))
                <div class="mb-5 rounded-md border border-green-300 bg-green-50 text-green-800 text-sm px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif

            <div class="form-card reveal bg-white border border-[#E7E9ED] rounded-lg p-6 md:p-8 shadow-sm">
                <form method="POST" action="{{ route('distributors.store') }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="company_name" class="block text-[11px] tracking-[0.1em] font-semibold text-[#10203B] mb-1.5">
                                COMPANY NAME
                            </label>
                            <input type="text" name="company_name" id="company_name" value="{{ old('company_name') }}"
                                   class="form-input-anim w-full rounded border border-[#E4D9BE] bg-[#FBF3E3] px-3 py-2 text-sm text-[#232B3B] focus:outline-none focus:ring-2 focus:ring-[#D9A441]">
                            @error('company_name')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact_name" class="block text-[11px] tracking-[0.1em] font-semibold text-[#10203B] mb-1.5">
                                CONTACT NAME
                            </label>
                            <input type="text" name="contact_name" id="contact_name" value="{{ old('contact_name') }}"
                                   class="form-input-anim w-full rounded border border-[#E4D9BE] bg-[#FBF3E3] px-3 py-2 text-sm text-[#232B3B] focus:outline-none focus:ring-2 focus:ring-[#D9A441]">
                            @error('contact_name')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="email" class="block text-[11px] tracking-[0.1em] font-semibold text-[#10203B] mb-1.5">
                                EMAIL
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                   class="form-input-anim w-full rounded border border-[#E4D9BE] bg-[#FBF3E3] px-3 py-2 text-sm text-[#232B3B] focus:outline-none focus:ring-2 focus:ring-[#D9A441]">
                            @error('email')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-[11px] tracking-[0.1em] font-semibold text-[#10203B] mb-1.5">
                                PHONE
                            </label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                                   class="form-input-anim w-full rounded border border-[#E4D9BE] bg-[#FBF3E3] px-3 py-2 text-sm text-[#232B3B] focus:outline-none focus:ring-2 focus:ring-[#D9A441]">
                            @error('phone')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="country_territory" class="block text-[11px] tracking-[0.1em] font-semibold text-[#10203B] mb-1.5">
                                COUNTRY / TERRITORY REQUESTED
                            </label>
                            <input type="text" name="country_territory" id="country_territory" value="{{ old('country_territory') }}"
                                   class="form-input-anim w-full rounded border border-[#E4D9BE] bg-[#FBF3E3] px-3 py-2 text-sm text-[#232B3B] focus:outline-none focus:ring-2 focus:ring-[#D9A441]">
                            @error('country_territory')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="years_in_sports_retail" class="block text-[11px] tracking-[0.1em] font-semibold text-[#10203B] mb-1.5">
                                YEARS IN FASHION RETAIL
                            </label>
                            <input type="number" min="0" max="100" name="years_in_sports_retail" id="years_in_sports_retail" value="{{ old('years_in_sports_retail') }}"
                                   class="form-input-anim w-full rounded border border-[#E4D9BE] bg-[#FBF3E3] px-3 py-2 text-sm text-[#232B3B] focus:outline-none focus:ring-2 focus:ring-[#D9A441]">
                            @error('years_in_sports_retail')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="business_details" class="block text-[11px] tracking-[0.1em] font-semibold text-[#10203B] mb-1.5">
                            TELL US ABOUT YOUR BUSINESS
                        </label>
                        <textarea name="business_details" id="business_details" rows="4"
                                  class="form-input-anim w-full rounded border border-[#E4D9BE] bg-[#FBF3E3] px-3 py-2 text-sm text-[#232B3B] focus:outline-none focus:ring-2 focus:ring-[#D9A441] resize-y">{{ old('business_details') }}</textarea>
                        @error('business_details')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="btn-submit-animated w-full bg-[#10203B] text-white text-sm font-semibold py-3 rounded hover:bg-[#18305a] transition-colors">
                        Submit application
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="bg-[#10203B] text-gray-300">
        <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-10 text-[13px]">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 rounded bg-[#D9A441] flex items-center justify-center text-[#10203B] font-bold text-sm">L</div>
                    <span class="font-bold text-white text-sm">LEGACY LEATHER</span>
                </div>
                <p class="text-gray-400 leading-relaxed">
                    We manufacture custom leather jacket solutions for retailers, boutiques, fashion brands,
                    distributors, and international buyers worldwide. OEM, private label and bulk
                    production across 40+ countries.
                </p>
                <div class="flex gap-3 mt-4 text-gray-400">
                    <span>&#128247;</span><span>🧥</span><span>&#128279;</span><span>&#127760;</span>
                </div>
            </div>

            <div>
                <h4 class="text-[#D9A441] font-semibold mb-3">Company</h4>
                <ul class="space-y-2 text-gray-300">
                    <li><a href="{{ route('brand-story') }}" class="hover:text-[#D9A441]">Brand Story</a></li>
                    <li><a href="{{ route('manufacturing') }}" class="hover:text-[#D9A441]">Manufacturing</a></li>
                    <li><a href="{{ route('innovation') }}" class="hover:text-[#D9A441]">Innovation Lab</a></li>
                    <li><a href="{{ route('certifications') }}" class="hover:text-[#D9A441]">Certifications</a></li>
                    <li><a href="{{ route('global-projects') }}" class="hover:text-[#D9A441]">Global Projects</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-[#D9A441] font-semibold mb-3">Business</h4>
                <ul class="space-y-2 text-gray-300">
                    <li><a href="{{ route('inspiration') }}" class="hover:text-[#D9A441]">Inspiration</a></li>
                    <li><a href="{{ route('oem') }}" class="hover:text-[#D9A441]">OEM &amp; Private Label</a></li>
                    <li><a href="{{ route('industries') }}" class="hover:text-[#D9A441]">Industry Solutions</a></li>
                    <li><a href="{{ route('distributors.index') }}" class="hover:text-[#D9A441]">Distributors &amp; Franchise</a></li>
                    <li><a href="{{ route('compare.index') }}" class="hover:text-[#D9A441]">Compare Jackets</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-[#D9A441] font-semibold mb-3">Global Office</h4>
                <p class="text-gray-300 leading-relaxed flex gap-2">
                    <span>&#128205;</span>
                    <span>Legacy Leather Industrial Park,<br>Sialkot, Pakistan</span>
                </p>
                <p class="text-gray-300 mt-3 flex items-center gap-2"><span>&#128222;</span> +92 300 000 0000</p>
                <p class="text-gray-300 flex items-center gap-2"><span>&#9993;</span> export@legacyleather.com</p>
            </div>
        </div>

        <div class="border-t border-white/10 py-4">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between text-[12px] text-gray-500">
                <span>&copy; {{ date('Y') }} Legacy Leather. All rights reserved.</span>
                <span>Crafted in Sialkot &middot; Trusted Worldwide</span>
            </div>
        </div>
    </footer>

    <script>
        // ── SCROLL REVEAL ──
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    setTimeout(() => entry.target.classList.add('visible'), i * 60);
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
    </script>
</body>
</html>