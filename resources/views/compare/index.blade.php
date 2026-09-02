
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Leather Jacket Comparison Tool — Legacy Leather</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', 'Helvetica Neue', Arial, sans-serif;
        }
    </style>
</head>

<body class="bg-white text-[#232B3B]">

    {{-- ===================== TOP UTILITY BAR ===================== --}}
    <div class="bg-[#10203B] text-gray-300 text-[11px]">
        <div class="max-w-7xl mx-auto px-6 py-1.5 flex items-center justify-between">

            <span class="tracking-wide">
                WORLDWIDE EXPORT &middot; PREMIUM LEATHER CRAFTSMANSHIP
            </span>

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

            {{-- Logo --}}
            <div class="flex items-center gap-3">

                <div class="w-9 h-9 rounded bg-[#10203B] flex items-center justify-center text-[#D9A441] font-bold">
                    L
                </div>

                <div class="leading-tight">

                    <div class="font-extrabold text-[#10203B] text-[15px]">
                        LEGACY <span class="text-[#D9A441]">LEATHER</span>
                    </div>

                    <div class="text-[10px] tracking-[0.15em] text-[#8A93A3] font-medium">
                        GLOBAL CUSTOM MANUFACTURING
                    </div>

                </div>

            </div>


            {{-- Navigation --}}
            <nav class="hidden xl:flex items-center gap-5 text-[13px] font-medium text-[#232B3B]">

                <a href="/" class="hover:text-[#D9A441]">
                    Home
                </a>

                <a href="{{ route('inspiration') }}" class="hover:text-[#D9A441]">
                    Inspiration
                </a>

                <a href="{{ route('manufacturing') }}" class="hover:text-[#D9A441]">
                    Manufacturing
                </a>

                <a href="{{ route('oem') }}" class="hover:text-[#D9A441]">
                    OEM
                </a>

                <a href="{{ route('industries') }}" class="hover:text-[#D9A441]">
                    Industries
                </a>

                <a href="{{ route('innovation') }}" class="hover:text-[#D9A441]">
                    Innovation
                </a>

                <a href="{{ route('gallery') }}" class="hover:text-[#D9A441]">
                    Gallery
                </a>

                <a href="{{ route('brand-story') }}" class="hover:text-[#D9A441]">
                    Brand
                </a>

                <a href="{{ route('contact') }}" class="hover:text-[#D9A441]">
                    Contact
                </a>

            </nav>


            {{-- Search --}}
            <div class="relative">

                <button
                    onclick="document.getElementById('search-box').classList.toggle('hidden')"
                    class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-gray-600"
                    aria-label="Search"
                >
                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                        />
                    </svg>
                </button>

                <div
                    id="search-box"
                    class="hidden absolute right-0 top-10 bg-white border border-[#E7E9ED] rounded-lg shadow-lg p-2 z-50"
                >

                    <input
                        type="text"
                        placeholder="Search jackets..."
                        class="w-56 px-3 py-2 text-sm border border-[#E7E9ED] rounded outline-none focus:border-[#D9A441]"
                        onkeydown="if(event.key==='Enter'){window.location.href='/gallery?search='+encodeURIComponent(this.value)}"
                    >

                </div>

            </div>

        </div>

    </header>


    {{-- ===================== HERO ===================== --}}
    <section class="bg-[#F1E8D6]">

        <div class="max-w-7xl mx-auto px-6 pt-12 pb-14">

            <p class="text-[11px] tracking-[0.2em] font-semibold text-[#D9A441] mb-3">
                COMPARISON TOOL
            </p>

            <h1
                style="
                    font-family:'Manrope',sans-serif;
                    font-weight:800;
                    font-size:80px;
                    line-height:1.05;
                    color:#1B2035;
                "
            >
                Find the right jacket
                <span class="text-[#D9A441]">
                    side by side.
                </span>
            </h1>

            <p class="mt-4 text-sm md:text-base text-[#5C6470] max-w-xl leading-relaxed">
                Compare material, weight, stitching, lining and durability
                across our flagship leather jacket range.
            </p>

        </div>

    </section>


    {{-- ===================== COMPARISON TABLE ===================== --}}
    <section class="max-w-7xl mx-auto px-6 py-14">

        <div class="border border-[#E7E9ED] rounded-lg overflow-hidden">

            <table class="w-full text-left text-[13px]">

                {{-- ===================== TABLE HEADER ===================== --}}
                <thead>

                    <tr class="bg-[#10203B] text-white">

                        <th class="px-5 py-4 font-semibold align-bottom w-32">
                            Spec
                        </th>

                        @foreach ($jackets as $jacket)

                            <th class="px-5 py-4 align-bottom">

                                <div class="flex items-center gap-2.5">

                                    {{-- Product Image --}}
                                    <div class="w-11 h-11 rounded-full bg-[#D9A441]/20 border border-[#D9A441]/40 flex items-center justify-center overflow-hidden shrink-0">

                                        @if ($jacket->image_path)

                                            <img
                                                src="{{ asset($jacket->image_path) }}"
                                                alt="{{ $jacket->name }}"
                                                class="w-full h-full object-cover"
                                            >

                                        @else

                                            <span class="text-[#D9A441] font-bold text-xs">
                                                LL
                                            </span>

                                        @endif

                                    </div>


                                    {{-- Product Name --}}
                                    <div>

                                        <div class="font-bold text-white leading-tight">
                                            {{ $jacket->name }}
                                        </div>

                                        <div class="text-[10px] tracking-[0.1em] text-[#D9A441] font-semibold">
                                            {{ $jacket->category }}
                                        </div>

                                    </div>

                                </div>

                            </th>

                        @endforeach

                    </tr>

                </thead>


                {{-- ===================== TABLE BODY ===================== --}}
                <tbody>

                    {{-- Material --}}
                    <tr class="bg-white border-t border-[#E7E9ED]">

                        <td class="px-5 py-3 font-semibold text-[#10203B]">
                            Material
                        </td>

                        @foreach ($jackets as $jacket)

                            <td class="px-5 py-3 text-[#5C6470]">
                                {{ $jacket->material }}
                            </td>

                        @endforeach

                    </tr>


                    {{-- Weight --}}
                    <tr class="bg-[#F8F9FB] border-t border-[#E7E9ED]">

                        <td class="px-5 py-3 font-semibold text-[#10203B]">
                            Weight
                        </td>

                        @foreach ($jackets as $jacket)

                            <td class="px-5 py-3 text-[#5C6470]">
                                {{ $jacket->weight_range }}
                            </td>

                        @endforeach

                    </tr>


                    {{-- Construction --}}
                    <tr class="bg-white border-t border-[#E7E9ED]">

                        <td class="px-5 py-3 font-semibold text-[#10203B]">
                            Construction
                        </td>

                        @foreach ($jackets as $jacket)

                            <td class="px-5 py-3 text-[#5C6470]">
                                {{ $jacket->panel_count }}
                            </td>

                        @endforeach

                    </tr>


                    {{-- Stitching --}}
                    <tr class="bg-[#F8F9FB] border-t border-[#E7E9ED]">

                        <td class="px-5 py-3 font-semibold text-[#10203B]">
                            Stitching
                        </td>

                        @foreach ($jackets as $jacket)

                            <td class="px-5 py-3 text-[#5C6470]">
                                {{ $jacket->stitching }}
                            </td>

                        @endforeach

                    </tr>


                    {{-- Lining --}}
                    <tr class="bg-white border-t border-[#E7E9ED]">

                        <td class="px-5 py-3 font-semibold text-[#10203B]">
                            Lining
                        </td>

                        @foreach ($jackets as $jacket)

                            <td class="px-5 py-3 text-[#5C6470]">
                                {{ $jacket->surface }}
                            </td>

                        @endforeach

                    </tr>


                    {{-- Hardware --}}
                    <tr class="bg-[#F8F9FB] border-t border-[#E7E9ED]">

                        <td class="px-5 py-3 font-semibold text-[#10203B]">
                            Hardware
                        </td>

                        @foreach ($jackets as $jacket)

                            <td class="px-5 py-3 text-[#5C6470]">
                                {{ $jacket->bladder }}
                            </td>

                        @endforeach

                    </tr>


                    {{-- Durability --}}
                    <tr class="bg-white border-t border-[#E7E9ED]">

                        <td class="px-5 py-3 font-semibold text-[#10203B]">
                            Durability
                        </td>

                        @foreach ($jackets as $jacket)

                            <td class="px-5 py-3 text-[#D9A441] tracking-wide">
                                {{ $jacket->durability_stars }}
                            </td>

                        @endforeach

                    </tr>


                    {{-- Premium Quality --}}
                    <tr class="bg-[#F8F9FB] border-t border-[#E7E9ED]">

                        <td class="px-5 py-3 font-semibold text-[#10203B]">
                            Genuine Leather Certified
                        </td>

                        @foreach ($jackets as $jacket)

                            <td class="px-5 py-3">

                                @if ($jacket->premium_quality)

                                    <span class="text-[#1C9A5B] font-medium">
                                        &#10003; Certified
                                    </span>

                                @else

                                    <span class="text-[#8A93A3]">
                                        — —
                                    </span>

                                @endif

                            </td>

                        @endforeach

                    </tr>

                </tbody>

            </table>

        </div>

    </section>


    {{-- ===================== FOOTER ===================== --}}
    <footer class="bg-[#10203B] text-gray-300">

        <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-4 gap-10 text-[13px]">

            {{-- Company Description --}}
            <div>

                <div class="flex items-center gap-2 mb-3">

                    <div class="w-7 h-7 rounded bg-[#D9A441] flex items-center justify-center text-[#10203B] font-bold text-sm">
                        L
                    </div>

                    <span class="font-bold text-white text-sm">
                        LEGACY LEATHER
                    </span>

                </div>

                <p class="text-gray-400 leading-relaxed">
                    We manufacture custom leather jacket solutions for
                    retailers, boutiques, fashion brands, distributors,
                    and international buyers worldwide. OEM, private
                    label and bulk production across 40+ countries.
                </p>

                <div class="flex gap-3 mt-4 text-gray-400">
                    <span>&#128247;</span>
                    <span>🧥</span>
                    <span>&#128279;</span>
                    <span>&#127760;</span>
                </div>

            </div>


            {{-- Company --}}
            <div>

                <h4 class="text-[#D9A441] font-semibold mb-3">
                    Company
                </h4>

                <ul class="space-y-2 text-gray-300">

                    <li>
                        <a href="{{ route('brand-story') }}" class="hover:text-[#D9A441]">
                            Brand Story
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('manufacturing') }}" class="hover:text-[#D9A441]">
                            Manufacturing
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('innovation') }}" class="hover:text-[#D9A441]">
                            Innovation Lab
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('certifications') }}" class="hover:text-[#D9A441]">
                            Certifications
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('global-projects') }}" class="hover:text-[#D9A441]">
                            Global Projects
                        </a>
                    </li>

                </ul>

            </div>


            {{-- Business --}}
            <div>

                <h4 class="text-[#D9A441] font-semibold mb-3">
                    Business
                </h4>

                <ul class="space-y-2 text-gray-300">

                    <li>
                        <a href="{{ route('inspiration') }}" class="hover:text-[#D9A441]">
                            Inspiration
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('oem') }}" class="hover:text-[#D9A441]">
                            OEM &amp; Private Label
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('industries') }}" class="hover:text-[#D9A441]">
                            Industry Solutions
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('distributors.index') }}" class="hover:text-[#D9A441]">
                            Distributor Portal
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('compare.index') }}" class="hover:text-[#D9A441]">
                            Compare Jackets
                        </a>
                    </li>

                </ul>

            </div>


            {{-- Global Office --}}
            <div>

                <h4 class="text-[#D9A441] font-semibold mb-3">
                    Global Office
                </h4>

                <p class="text-gray-300 leading-relaxed flex gap-2">

                    <span>&#128205;</span>

                    <span>
                        Legacy Leather Industrial Park,<br>
                        Sialkot, Pakistan
                    </span>

                </p>

                <p class="text-gray-300 mt-3 flex items-center gap-2">
                    <span>&#128222;</span>
                    +92 300 000 0000
                </p>

                <p class="text-gray-300 flex items-center gap-2">
                    <span>&#9993;</span>
                    export@legacyleather.com
                </p>

            </div>

        </div>


        {{-- Copyright --}}
        <div class="border-t border-white/10 py-4">

            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between text-[12px] text-gray-500">

                <span>
                    &copy; {{ date('Y') }} Legacy Leather. All rights reserved.
                </span>

                <span>
                    Crafted in Sialkot &middot; Trusted Worldwide
                </span>

            </div>

        </div>

    </footer>

</body>
</html>