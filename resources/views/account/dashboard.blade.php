@extends('layouts.app')

@section('title', 'My Dashboard — Legacy Leather')

@section('content')

<style>

/* =========================================================
   LEGACY LEATHER PREMIUM DASHBOARD
========================================================= */

.legacy-dashboard {
    animation: dashboardFadeIn .7s ease-out both;
}

@keyframes dashboardFadeIn {
    from {
        opacity: 0;
        transform: translateY(18px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}


/* =========================================================
   PREMIUM CARD
========================================================= */

.legacy-card {
    position: relative;
    overflow: hidden;

    transition:
        transform .35s cubic-bezier(.22,1,.36,1),
        box-shadow .35s ease,
        border-color .35s ease;
}

.legacy-card::before {
    content: "";

    position: absolute;

    top: 0;
    left: -130%;

    width: 80%;
    height: 100%;

    background: linear-gradient(
        90deg,
        transparent,
        rgba(212,175,55,.08),
        transparent
    );

    transform: skewX(-20deg);

    transition: left .75s ease;

    pointer-events: none;
}

.legacy-card:hover {
    transform: translateY(-5px);

    border-color: rgba(212,175,55,.25);

    box-shadow:
        0 18px 45px rgba(15,23,42,.08),
        0 0 28px rgba(212,175,55,.06);
}

.legacy-card:hover::before {
    left: 135%;
}


/* =========================================================
   CUSTOMER HEADER
========================================================= */

.legacy-customer-card {
    position: relative;
    overflow: hidden;
}

.legacy-customer-card::after {
    content: "";

    position: absolute;

    width: 220px;
    height: 220px;

    right: -90px;
    top: -100px;

    border-radius: 50%;

    background: rgba(212,175,55,.07);

    filter: blur(3px);

    pointer-events: none;
}

.legacy-avatar {
    transition:
        transform .4s ease,
        box-shadow .4s ease;
}

.legacy-customer-card:hover .legacy-avatar {
    transform: rotate(-5deg) scale(1.08);

    box-shadow:
        0 0 0 8px rgba(212,175,55,.06),
        0 10px 30px rgba(212,175,55,.12);
}


/* =========================================================
   ICONS
========================================================= */

.legacy-icon {
    transition:
        transform .35s cubic-bezier(.22,1,.36,1),
        background-color .35s ease,
        box-shadow .35s ease;
}

.legacy-card:hover .legacy-icon {
    transform: translateY(-3px) scale(1.08);

    box-shadow:
        0 8px 20px rgba(212,175,55,.12);
}


/* =========================================================
   FLOATING ICON
========================================================= */

.legacy-floating {
    animation: gentleFloat 4s ease-in-out infinite;
}

@keyframes gentleFloat {

    0%,
    100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-5px);
    }

}


/* =========================================================
   PRODUCT ROW
========================================================= */

.legacy-product-row {
    position: relative;

    border-radius: 14px;

    padding-left: 10px;
    padding-right: 10px;

    transition:
        background-color .3s ease,
        transform .3s ease,
        padding-left .3s ease;
}

.legacy-product-row:hover {
    background: rgba(212,175,55,.045);

    transform: translateX(4px);

    padding-left: 14px;
}

.legacy-product-icon {
    transition:
        transform .35s ease,
        background-color .35s ease,
        box-shadow .35s ease;
}

.legacy-product-row:hover .legacy-product-icon {
    transform: rotate(-4deg) scale(1.08);

    background-color: rgba(212,175,55,.10);

    box-shadow:
        0 8px 18px rgba(212,175,55,.10);
}


/* =========================================================
   STATUS
========================================================= */

.legacy-status {
    transition:
        transform .3s ease,
        box-shadow .3s ease;
}

.legacy-status:hover {
    transform: scale(1.05);

    box-shadow:
        0 5px 15px rgba(0,0,0,.06);
}

.legacy-status.status-production {
    animation: statusPulse 2.5s ease-in-out infinite;
}

@keyframes statusPulse {

    0%,
    100% {
        box-shadow:
            0 0 0 0 rgba(212,175,55,0);
    }

    50% {
        box-shadow:
            0 0 0 5px rgba(212,175,55,.08);
    }

}


/* =========================================================
   TOTAL
========================================================= */

.legacy-total {
    transition:
        transform .3s ease;
}

.legacy-total:hover {
    transform: scale(1.02);
}

.legacy-total-price {
    position: relative;
}

.legacy-total-price::after {
    content: "";

    position: absolute;

    left: 0;
    right: 0;
    bottom: -4px;

    height: 2px;

    background: linear-gradient(
        90deg,
        transparent,
        #d4af37,
        transparent
    );

    transform: scaleX(0);

    transition:
        transform .35s ease;
}

.legacy-total:hover
.legacy-total-price::after {
    transform: scaleX(1);
}


/* =========================================================
   SAVED DESIGNS
========================================================= */

.legacy-design {
    position: relative;

    overflow: hidden;

    transition:
        transform .35s ease,
        box-shadow .35s ease;
}

.legacy-design::after {
    content: "";

    position: absolute;

    inset: 0;

    background: linear-gradient(
        135deg,
        rgba(255,255,255,0),
        rgba(212,175,55,.12)
    );

    opacity: 0;

    transition:
        opacity .35s ease;
}

.legacy-design:hover {
    transform:
        translateY(-5px)
        scale(1.02);

    box-shadow:
        0 15px 30px rgba(15,23,42,.10);
}

.legacy-design:hover::after {
    opacity: 1;
}

.legacy-design img {
    transition:
        transform .5s cubic-bezier(.22,1,.36,1);
}

.legacy-design:hover img {
    transform: scale(1.08);
}


/* =========================================================
   ENTRANCE ANIMATIONS
========================================================= */

.legacy-animate-1 {
    animation:
        cardReveal .65s .08s ease-out both;
}

.legacy-animate-2 {
    animation:
        cardReveal .65s .16s ease-out both;
}

.legacy-animate-3 {
    animation:
        cardReveal .65s .24s ease-out both;
}

.legacy-animate-4 {
    animation:
        cardReveal .65s .32s ease-out both;
}

@keyframes cardReveal {

    from {
        opacity: 0;

        transform:
            translateY(25px);
    }

    to {
        opacity: 1;

        transform:
            translateY(0);
    }

}


/* =========================================================
   GOLD SHIMMER
========================================================= */

.legacy-gold-shimmer {

    background: linear-gradient(
        110deg,
        #b88a20 0%,
        #d4af37 35%,
        #f4d76a 50%,
        #d4af37 65%,
        #b88a20 100%
    );

    background-size: 200% auto;

    animation:
        goldShimmer 4s linear infinite;
}

@keyframes goldShimmer {

    to {
        background-position:
            200% center;
    }

}


/* =========================================================
   EMPTY STATE
========================================================= */

.legacy-empty {

    animation:
        emptyAppear .7s ease-out both;
}

@keyframes emptyAppear {

    from {
        opacity: 0;

        transform:
            scale(.96);
    }

    to {
        opacity: 1;

        transform:
            scale(1);
    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 640px) {

    .legacy-card:hover {
        transform:
            translateY(-2px);
    }

    .legacy-product-row:hover {

        transform: none;

        padding-left: 10px;
    }

}


/* =========================================================
   REDUCED MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .legacy-dashboard,
    .legacy-animate-1,
    .legacy-animate-2,
    .legacy-animate-3,
    .legacy-animate-4,
    .legacy-floating,
    .legacy-status.status-production,
    .legacy-gold-shimmer,
    .legacy-empty {

        animation: none !important;
    }

    .legacy-card,
    .legacy-product-row,
    .legacy-design,
    .legacy-icon,
    .legacy-avatar {

        transition: none !important;
    }

}

</style>


{{-- =========================================================
     MAIN DASHBOARD
========================================================= --}}

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 legacy-dashboard">

    @if($latestOrder)

        {{-- =================================================
             CUSTOMER HEADER
        ================================================== --}}

        <div class="mb-8">

            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm legacy-card legacy-customer-card legacy-animate-1">

                <div class="flex items-center justify-between gap-5">

                    <div class="flex items-center gap-4">

                        {{-- User Icon --}}

                        <div class="w-14 h-14 rounded-2xl bg-gold/10 flex items-center justify-center shrink-0 legacy-avatar legacy-floating">

                            <svg class="w-7 h-7 text-gold"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                />

                            </svg>

                        </div>


                        <div>

                            <p class="text-xs font-black uppercase tracking-widest text-gold mb-1">
                                Latest Customer
                            </p>

                            <h1 class="font-display font-black text-navy text-2xl sm:text-3xl">

                                {{ $latestOrder->first_name }}

                                {{ $latestOrder->last_name }}

                            </h1>

                        </div>

                    </div>


                    {{-- Shopping Bag --}}

                    <div class="hidden sm:flex w-12 h-12 rounded-xl bg-gray-50 items-center justify-center legacy-icon">

                        <svg class="w-6 h-6 text-navy/50"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-width="2"
                                d="M6 8h12l1 12H5L6 8z"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-width="2"
                                d="M9 8V6a3 3 0 016 0v2"
                            />

                        </svg>

                    </div>

                </div>

            </div>

        </div>


        {{-- =================================================
             STAT CARDS
        ================================================== --}}

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">


            {{-- Order --}}

            <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm legacy-card legacy-animate-1">

                <div class="flex items-center gap-4">

                    <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center legacy-icon">

                        <svg class="w-5 h-5 text-blue-500"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h6l5 5v11a2 2 0 01-2 2z"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-width="2"
                                d="M13 3v5h5"
                            />

                        </svg>

                    </div>


                    <div>

                        <p class="text-xs font-black uppercase tracking-wider text-gray-400">
                            Order
                        </p>

                        <p class="font-display font-black text-navy text-lg mt-1">
                            {{ $latestOrder->order_number }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- Items --}}

            <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm legacy-card legacy-animate-2">

                <div class="flex items-center gap-4">

                    <div class="w-11 h-11 rounded-xl bg-purple-50 flex items-center justify-center legacy-icon">

                        <svg class="w-5 h-5 text-purple-500"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"
                            />

                        </svg>

                    </div>


                    <div>

                        <p class="text-xs font-black uppercase tracking-wider text-gray-400">
                            Items Purchased
                        </p>

                        <p class="font-display font-black text-navy text-2xl mt-1">
                            {{ $latestOrder->items->sum('quantity') }}
                        </p>

                    </div>

                </div>

            </div>


            {{-- In Transit --}}

            <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm legacy-card legacy-animate-3">

                <div class="flex items-center gap-4">

                    <div class="w-11 h-11 rounded-xl bg-gold/10 flex items-center justify-center legacy-icon">

                        <svg class="w-5 h-5 text-gold"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-width="2"
                                d="M3 7h11v10H3V7zm11 5h4l3 3v2h-7v-5z"
                            />

                        </svg>

                    </div>


                    <div>

                        <p class="text-xs font-black uppercase tracking-wider text-gray-400">
                            In Transit
                        </p>

                        <p class="font-display font-black text-navy text-2xl mt-1">
                            {{ $inTransitCount }}
                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- =================================================
             MAIN CONTENT
        ================================================== --}}

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">


            {{-- =================================================
                 LATEST PURCHASE
            ================================================== --}}

            <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 p-6 shadow-sm legacy-card legacy-animate-4">


                {{-- Heading --}}

                <div class="flex items-center justify-between mb-6">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-xl bg-gold/10 flex items-center justify-center legacy-icon">

                            <svg class="w-5 h-5 text-gold"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-width="2"
                                    d="M12 8v4l3 2"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-width="2"
                                    d="M3.05 11a9 9 0 101.75-5.25"
                                />

                                <path
                                    stroke-linecap="round"
                                    stroke-width="2"
                                    d="M3 4v5h5"
                                />

                            </svg>

                        </div>


                        <div>

                            <h2 class="font-display font-black text-navy text-lg">
                                Latest Purchase
                            </h2>

                            <p class="text-xs text-gray-400 mt-1">
                                Most recent customer purchase
                            </p>

                        </div>

                    </div>


                    {{-- Date --}}

                    <div class="flex items-center gap-2 text-xs text-gray-400">

                        <svg class="w-4 h-4"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-width="2"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"
                            />

                        </svg>

                        {{ $latestOrder->created_at->format('M d, Y') }}

                    </div>

                </div>


                {{-- Order Information --}}

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-4 rounded-xl bg-gray-50 mb-5">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-lg bg-white flex items-center justify-center legacy-icon">

                            <svg class="w-5 h-5 text-navy/50"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-width="2"
                                    d="M9 14h6m-6-4h6m2 9H7a2 2 0 01-2-2V5a2 2 0 012-2h10a2 2 0 012 2v12a2 2 0 01-2 2z"
                                />

                            </svg>

                        </div>


                        <div>

                            <p class="text-xs text-gray-400 uppercase tracking-wider font-black">
                                Order Number
                            </p>

                            <p class="text-sm font-black text-navy mt-1">
                                {{ $latestOrder->order_number }}
                            </p>

                        </div>

                    </div>


                    {{-- Status --}}

                    <span class="legacy-status

                        @if($latestOrder->status === 'in_production')
                            status-production
                        @endif

                        text-[10px]
                        font-black
                        uppercase
                        tracking-wide
                        px-3
                        py-1.5
                        rounded-full

                        @if($latestOrder->status === 'delivered')
                            bg-green-50 text-green-600

                        @elseif($latestOrder->status === 'in_production')
                            bg-gold/10 text-gold

                        @elseif($latestOrder->status === 'shipped')
                            bg-purple-50 text-purple-600

                        @elseif($latestOrder->status === 'cancelled')
                            bg-red-50 text-red-600

                        @else
                            bg-blue-50 text-blue-600
                        @endif
                    ">

                        {{ str_replace('_', ' ', $latestOrder->status) }}

                    </span>

                </div>


                {{-- =================================================
                     PRODUCTS
                ================================================== --}}

                <div class="space-y-2">

                    @foreach($latestOrder->items as $item)

                        <div class="flex items-center gap-4 py-4 border-b border-gray-50 last:border-0 legacy-product-row">


                            {{-- Jacket Icon --}}

                            <div class="w-12 h-12 rounded-xl bg-cream-dark flex items-center justify-center shrink-0 legacy-product-icon">

                                <svg class="w-6 h-6 text-navy/40"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-width="1.8"
                                        d="M8 5l4-2 4 2 3 4-3 2v9H8v-9L5 9l3-4z"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-width="1.8"
                                        d="M8 5l4 4 4-4"
                                    />

                                </svg>

                            </div>


                            {{-- Product Name --}}

                            <div class="flex-1 min-w-0">

                                <p class="text-sm font-black text-navy truncate">
                                    {{ $item->product_name }}
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    Quantity:
                                    {{ $item->quantity }}
                                </p>

                            </div>


                            {{-- Price --}}

                            <div class="text-right shrink-0">

                                <p class="text-sm font-black text-navy">
                                    ${{ number_format($item->unit_price, 0) }}
                                </p>

                                <p class="text-[10px] text-gray-400 uppercase tracking-wide">
                                    each
                                </p>

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- =================================================
                     TOTAL
                ================================================== --}}

                <div class="flex items-center justify-between pt-5 mt-3 border-t border-gray-100 legacy-total">

                    <div class="flex items-center gap-2">

                        <svg class="w-5 h-5 text-gold"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-width="2"
                                d="M12 8c-2 0-3 1-3 2s1 2 3 2 3 1 3 2-1 2-3 2m0-10v2m0 8v2m7-6a7 7 0 11-14 0 7 7 0 0114 0z"
                            />

                        </svg>

                        <span class="text-sm font-black text-gray-500">
                            Total
                        </span>

                    </div>


                    <span class="font-display font-black text-navy text-xl legacy-total-price">

                        ${{ number_format($latestOrder->total, 0) }}

                    </span>

                </div>

            </div>


            {{-- =================================================
                 RIGHT COLUMN
            ================================================== --}}

            <div class="space-y-6">


                {{-- Customer --}}

                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm legacy-card legacy-animate-2">

                    <div class="flex items-center gap-3 mb-5">

                        <div class="w-10 h-10 rounded-xl bg-gold/10 flex items-center justify-center legacy-icon">

                            <svg class="w-5 h-5 text-gold"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7-7 7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                />

                            </svg>

                        </div>


                        <h2 class="font-display font-black text-navy text-base">
                            Customer
                        </h2>

                    </div>


                    <div class="flex items-center gap-3 p-4 rounded-xl bg-gray-50">

                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center legacy-icon">

                            <svg class="w-5 h-5 text-navy/40"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7-7 7 7 0 00-7 7h14a7 7 0 00-7-7 7 7 0 00-7 7z"
                                />

                            </svg>

                        </div>


                        <div>

                            <p class="text-[10px] font-black uppercase tracking-wider text-gray-400">
                                Name
                            </p>

                            <p class="text-sm font-black text-navy mt-1">

                                {{ $latestOrder->first_name }}
                                {{ $latestOrder->last_name }}

                            </p>

                        </div>

                    </div>

                </div>


                {{-- Saved Designs --}}

                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm legacy-card legacy-animate-3">

                    <div class="flex items-center gap-3 mb-4">

                        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center legacy-icon">

                            <svg class="w-5 h-5 text-purple-500"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                />

                            </svg>

                        </div>


                        <h2 class="font-display font-black text-navy text-base">
                            Saved Designs
                        </h2>

                    </div>


                    @if($savedDesigns->isEmpty())

                        <p class="text-sm text-gray-400 text-center py-5">
                            No saved designs yet.
                        </p>

                    @else

                        <div class="grid grid-cols-2 gap-3">

                            @foreach($savedDesigns->take(4) as $design)

                                <div class="rounded-xl overflow-hidden bg-gray-50 aspect-square legacy-design">

                                    <img
                                        src="{{ asset($design->image) }}"
                                        alt="{{ $design->name }}"
                                        class="w-full h-full object-contain p-2"
                                    >

                                </div>

                            @endforeach

                        </div>

                    @endif

                </div>

            </div>

        </div>


    @else

        {{-- =================================================
             NO ORDER STATE
        ================================================== --}}

        <div class="bg-white rounded-2xl border border-gray-100 p-12 shadow-sm text-center legacy-empty">

            <div class="w-16 h-16 mx-auto rounded-2xl bg-gold/10 flex items-center justify-center mb-5 legacy-floating">

                <svg class="w-8 h-8 text-gold"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path
                        stroke-linecap="round"
                        stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"
                    />

                </svg>

            </div>


            <h1 class="font-display font-black text-navy text-2xl">
                No Orders Yet
            </h1>


            <p class="text-sm text-gray-400 mt-2">
                No customer has placed an order yet.
            </p>

        </div>

    @endif

</div>

@endsection