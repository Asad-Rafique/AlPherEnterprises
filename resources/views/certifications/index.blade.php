{{--
    Certifications & Compliance page
    Color reference:
      Navy      #10203B  (header/footer, headings)
      Gold      #D9A441  (accent word, badges, CTA)
      Body text #5C6470  (paragraph copy)
      Card border #E7E9ED
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certifications & Compliance — Legacy Leather</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', 'Helvetica Neue', Arial, sans-serif; }
    </style>
</head>
<body class="bg-white text-[#232B3B]">

    {{-- ===================== HEADER / NAV ===================== --}}
    <header class="bg-[#10203B] text-white">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 bg-[#D9A441] rounded-md flex items-center justify-center">
                    <span class="text-[#10203B] font-black text-xs">L</span>
                </div>
                <span class="font-bold tracking-wide text-sm md:text-base">LEGACY <span class="font-light text-[#D9A441]">LEATHER</span></span>
            </div>

            <nav class="hidden lg:flex items-center gap-6 text-xs font-medium text-gray-200">
                <a href="{{ route('home') }}" class="hover:text-[#D9A441]">Home</a>
                <a href="{{ route('inspiration') }}" class="hover:text-[#D9A441]">Inspiration</a>
                <a href="{{ route('manufacturing') }}" class="hover:text-[#D9A441]">Manufacturing</a>
                <a href="{{ route('oem') }}" class="hover:text-[#D9A441]">OEM</a>
                <a href="{{ route('industries') }}" class="hover:text-[#D9A441]">Industries</a>
                <a href="{{ route('innovation') }}" class="hover:text-[#D9A441]">Innovation</a>
                <a href="{{ route('gallery') }}" class="hover:text-[#D9A441]">Gallery</a>
                <a href="{{ route('brand-story') }}" class="hover:text-[#D9A441]">Brand</a>
                <a href="{{ route('partner') }}" class="hover:text-[#D9A441]">Partners</a>
                <a href="{{ route('contact') }}" class="hover:text-[#D9A441]">Contact</a>
            </nav>
        </div>
    </header>

    {{-- ===================== HERO ===================== --}}
    <section class="max-w-7xl mx-auto px-6 pt-14 pb-10">
        <p class="text-[11px] tracking-[0.2em] font-semibold text-[#D9A441] mb-3">
            CERTIFICATIONS &amp; COMPLIANCE
        </p>
<h1 style="
font-family:'Manrope',sans-serif;
font-weight:800;
font-size:80px;
line-height:1.05;
color:#1B2035;">
            Independently <span class="text-[#D9A441]">verified.</span><br>
            Internationally trusted.
        </h1>
        <p class="mt-4 text-sm md:text-base text-[#5C6470] max-w-xl leading-relaxed">
            Every jacket we ship is backed by international quality, safety and sustainability
            standards — so brand partners, distributors and retailers can buy with full
            confidence.
        </p>
    </section>

    {{-- ===================== CERTIFICATION CARDS ===================== --}}
    <section class="max-w-7xl mx-auto px-6 pb-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ($certifications as $certification)
                <div class="border border-[#E7E9ED] rounded-lg p-5 hover:shadow-md transition-shadow">
                    <div class="w-9 h-9 rounded flex items-center justify-center bg-[#D9A441] text-white font-bold text-sm mb-4">
                        {{ $certification->badge_code }}
                    </div>
                    <h3 class="font-bold text-[#10203B] text-[15px] mb-1.5">
                        {{ $certification->title }}
                    </h3>
                    <p class="text-[13px] text-[#5C6470] leading-relaxed">
                        {{ $certification->description }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===================== QUALITY TESTING PROTOCOL TABLE ===================== --}}
    <section class="max-w-7xl mx-auto px-6 pb-20">
        <h6 style="
font-family:'Manrope',sans-serif;
font-weight:600;
font-size:60px;
line-height:1.05;
color:#1B2035;">Quality testing protocol</h6>

        <div class="overflow-x-auto border border-[#E7E9ED] rounded-lg">
            <table class="w-full text-left text-[13px]">
                <thead>
                    <tr class="bg-[#10203B] text-white">
                        <th class="px-5 py-3 font-semibold">Test</th>
                        <th class="px-5 py-3 font-semibold">Standard</th>
                        <th class="px-5 py-3 font-semibold">Frequency</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($qualityTests as $index => $test)
                        <tr class="{{ $index % 2 === 1 ? 'bg-[#F8F9FB]' : 'bg-white' }} border-t border-[#E7E9ED]">
                            <td class="px-5 py-3 font-semibold text-[#10203B]">{{ $test->test_name }}</td>
                            <td class="px-5 py-3 text-[#5C6470]">{{ $test->standard }}</td>
                            <td class="px-5 py-3 text-[#5C6470]">{{ $test->frequency }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="bg-[#10203B] text-gray-300">
        <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-10 text-[13px]">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-6 h-6 bg-[#D9A441] rounded-md flex items-center justify-center">
                        <span class="text-[#10203B] font-black text-[10px]">L</span>
                    </div>
                    <span class="font-bold text-white text-sm">LEGACY LEATHER</span>
                </div>
                <p class="text-gray-400 leading-relaxed">
                    We manufacture custom leather jacket solutions for retailers, boutiques,
                    fashion brands, distributors and international buyers — please select
                    your bulk production or wholesale offers.
                </p>
                <div class="flex gap-3 mt-4 text-gray-400">
                    <span>&#9993;</span><span>&#128488;</span><span>&#128279;</span><span>&#128225;</span>
                </div>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-3">COMPANY</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{ route('brand-story') }}" class="hover:text-[#D9A441]">Brand Story</a></li>
                    <li><a href="{{ route('manufacturing') }}" class="hover:text-[#D9A441]">Manufacturing</a></li>
                    <li><a href="{{ route('innovation') }}" class="hover:text-[#D9A441]">Innovation Lab</a></li>
                    <li><a href="{{ route('certifications') }}" class="hover:text-[#D9A441]">Certifications</a></li>
                    <li><a href="{{ route('global-projects') }}" class="hover:text-[#D9A441]">Global Projects</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-3">BUSINESS</h4>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{ route('inspiration') }}" class="hover:text-[#D9A441]">Inspiration</a></li>
                    <li><a href="{{ route('oem') }}" class="hover:text-[#D9A441]">OEM &amp; Private Label</a></li>
                    <li><a href="{{ route('industries') }}" class="hover:text-[#D9A441]">Industry Solutions</a></li>
                    <li><a href="{{ route('distributors.index') }}" class="hover:text-[#D9A441]">Distributor Portal</a></li>
                    <li><a href="{{ route('compare.index') }}" class="hover:text-[#D9A441]">Compare Jackets</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-3">Global Office</h4>
                <p class="text-gray-400 leading-relaxed">
                    Legacy Leather Industrial Park,<br>
                    Sialkot, Pakistan
                </p>
                <p class="text-gray-400 mt-2">+92 300 000 0000</p>
                <p class="text-gray-400">export@legacyleather.com</p>
            </div>
        </div>

        <div class="border-t border-white/10 py-4 text-center text-[12px] text-gray-500">
            &copy; {{ date('Y') }} Legacy Leather. All rights reserved.
        </div>
    </footer>

</body>
</html>