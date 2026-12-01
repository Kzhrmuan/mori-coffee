@extends('layouts.app')

@section('title', 'Mori Coffee')

@section('content')

<style>
    .mori-dashboard {
        background: #f8f7f3;
        color: #33291f;
        overflow: hidden;
    }

    .mori-hero {
        position: relative;
        min-height: 650px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f4efe4;
        border-radius: 20px;
        overflow: hidden;
        padding: 60px 30px;
    }

    .globe-container {
        position: absolute;
        width: min(750px, 90vw);
        aspect-ratio: 1 / 1;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        opacity: 0.55;
    }

    .globe {
        width: 100%;
        height: 100%;
        animation: globeRotate 60s linear infinite;
    }

    @keyframes globeRotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        max-width: 850px;
    }

    .hero-label {
        letter-spacing: 5px;
        font-size: 11px;
        text-transform: uppercase;
        color: #88785e;
        margin-bottom: 25px;
    }

    .hero-title {
        font-family: Georgia, serif;
        font-size: clamp(50px, 8vw, 100px);
        font-weight: 400;
        line-height: 1;
        margin-bottom: 10px;
        color: #34271e;
    }

    .hero-title span {
        font-style: italic;
        color: #805044;
    }

    .hero-description {
        max-width: 550px;
        margin: 25px auto;
        font-size: 16px;
        line-height: 1.9;
        color: #71685d;
    }

    .hero-button {
        display: inline-block;
        background: #35271e;
        color: white;
        text-decoration: none;
        padding: 14px 30px;
        border-radius: 50px;
        font-size: 12px;
        letter-spacing: 1px;
        transition: 0.3s;
    }

    .hero-button:hover {
        background: #80634e;
        color: white;
        transform: translateY(-3px);
    }

    .brand-intro {
        padding: 90px 20px;
        text-align: center;
        max-width: 850px;
        margin: auto;
    }

    .section-label {
        font-size: 11px;
        letter-spacing: 4px;
        color: #9a896d;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .brand-intro h2 {
        font-family: Georgia, serif;
        font-size: clamp(32px, 5vw, 50px);
        font-weight: 400;
        margin-bottom: 25px;
    }

    .brand-intro p {
        color: #766c60;
        line-height: 2;
        font-size: 16px;
    }

    .management-section {
        padding: 60px 20px 90px;
    }

    .management-title {
        text-align: center;
        margin-bottom: 45px;
    }

    .management-title h2 {
        font-family: Georgia, serif;
        font-size: 42px;
        font-weight: 400;
    }

    .management-card {
        background: #fff;
        border: 1px solid #eee8df;
        border-radius: 15px;
        padding: 30px;
        height: 100%;
        transition: 0.3s;
    }

    .management-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(50, 35, 20, 0.08);
    }

    .management-icon {
        font-size: 32px;
        margin-bottom: 20px;
    }

    .management-card h5 {
        font-family: Georgia, serif;
        font-size: 23px;
        margin-bottom: 12px;
    }

    .management-card p {
        color: #80766b;
        font-size: 14px;
        min-height: 45px;
    }

    .management-link {
        display: inline-block;
        margin-top: 15px;
        text-decoration: none;
        color: #624733;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .management-link:hover {
        color: #a17b54;
    }

    .mori-footer {
        text-align: center;
        padding: 30px 20px;
        border-top: 1px solid #e8e1d7;
        color: #938675;
        font-size: 12px;
        letter-spacing: 2px;
    }

    @media (max-width: 768px) {
        .mori-hero {
            min-height: 550px;
        }

        .brand-intro {
            padding: 60px 20px;
        }

        .management-section {
            padding: 40px 10px 60px;
        }

        .management-title h2 {
            font-size: 32px;
        }
    }
</style>

@php
    $lang = session('locale', 'id');
@endphp

<div class="mori-dashboard">

    {{-- HERO / GLOBE --}}
    <section class="mori-hero">

        <div class="globe-container">

            <svg class="globe"
                 viewBox="0 0 600 600"
                 xmlns="http://www.w3.org/2000/svg">

                <defs>
                    <radialGradient id="globeGradient">
                        <stop offset="0%" stop-color="#f7f0df"/>
                        <stop offset="80%" stop-color="#e6d9bd"/>
                        <stop offset="100%" stop-color="#c9b998"/>
                    </radialGradient>

                    <clipPath id="globeClip">
                        <circle cx="300" cy="300" r="260"/>
                    </clipPath>
                </defs>

                <circle cx="300" cy="300" r="260"
                        fill="url(#globeGradient)"
                        stroke="#b9a987"
                        stroke-width="1.5"/>

                <g clip-path="url(#globeClip)"
                   fill="none"
                   stroke="#b9a987"
                   stroke-width="1"
                   opacity="0.7">

                    {{-- Longitude --}}
                    <ellipse cx="300" cy="300" rx="80" ry="260"/>
                    <ellipse cx="300" cy="300" rx="160" ry="260"/>
                    <ellipse cx="300" cy="300" rx="220" ry="260"/>

                    {{-- Latitude --}}
                    <ellipse cx="300" cy="300" rx="260" ry="70"/>
                    <ellipse cx="300" cy="300" rx="260" ry="140"/>
                    <ellipse cx="300" cy="300" rx="260" ry="200"/>

                    <line x1="40" y1="300" x2="560" y2="300"/>
                    <line x1="300" y1="40" x2="300" y2="560"/>

                </g>

                {{-- Simplified continents --}}
                <g clip-path="url(#globeClip)"
                   fill="#c8b894"
                   opacity="0.65">

                    <path d="M130 130
                    L180 100 L220 110 L250 150
                    L235 185 L205 195 L190 230
                    L150 215 L130 180 Z"/>

                    <path d="M210 250
                    L250 240 L275 280
                    L265 330 L240 380
                    L215 350 L195 300 Z"/>

                    <path d="M310 110
                    L365 95 L420 130
                    L455 170 L430 210
                    L390 220 L365 190
                    L335 175 L300 150 Z"/>

                    <path d="M360 250
                    L405 230 L445 255
                    L460 300 L435 350
                    L400 390 L375 360
                    L350 315 Z"/>

                    <path d="M450 390
                    L490 400 L505 430
                    L480 455 L445 440 Z"/>

                </g>

                {{-- Globe markers --}}
                <g fill="#805044">
                    <circle cx="340" cy="335" r="5"/>
                    <circle cx="340" cy="335" r="12" opacity="0.15"/>

                    <circle cx="230" cy="180" r="4"/>
                    <circle cx="230" cy="180" r="10" opacity="0.15"/>

                    <circle cx="420" cy="250" r="4"/>
                    <circle cx="420" cy="250" r="10" opacity="0.15"/>
                </g>

            </svg>

        </div>

        <div class="hero-content">

            <div class="hero-label">
                MORI COFFEE · EST. INDONESIA
            </div>

            <h1 class="hero-title">
                Rooted in <span>Nature.</span>
            </h1>

            <h2 class="hero-title" style="font-size: clamp(35px, 5vw, 65px);">
                Made for Moments.
            </h2>

            <p class="hero-description">
                @if($lang == 'en')
                    Discover the warmth of coffee, the beauty of nature,
                    and meaningful moments in every cup.
                @else
                    Temukan kehangatan kopi, keindahan alam,
                    dan momen bermakna dalam setiap cangkir.
                @endif
            </p>

            <a href="{{ route('products.index') }}" class="hero-button">
                @if($lang == 'en')
                    EXPLORE OUR MENU →
                @else
                    JELAJAHI MENU KAMI →
                @endif
            </a>

        </div>

    </section>


    {{-- BRAND INTRO --}}
    <section class="brand-intro">

        <div class="section-label">
            @if($lang == 'en')
                OUR PHILOSOPHY
            @else
                FILOSOFI KAMI
            @endif
        </div>

        <h2>
            @if($lang == 'en')
                A Little Escape in Every Cup
            @else
                Sebuah Ketenangan dalam Setiap Cangkir
            @endif
        </h2>

        <p>
            @if($lang == 'en')
                Mori Coffee was created as a place to pause from the
                busy rhythm of everyday life. Inspired by the calmness
                of the forest, we believe every cup of coffee can bring
                comfort, warmth, and a moment worth remembering.
            @else
                Mori Coffee hadir sebagai tempat untuk berhenti sejenak
                dari kesibukan sehari-hari. Terinspirasi dari ketenangan
                hutan, kami percaya setiap cangkir kopi dapat menghadirkan
                kenyamanan, kehangatan, dan momen yang berharga.
            @endif
        </p>

    </section>


    {{-- MANAGEMENT --}}
    <section class="management-section">

        <div class="management-title">

            <div class="section-label">
                MANAGEMENT
            </div>

            <h2>
                @if($lang == 'en')
                    Manage Mori Coffee
                @else
                    Kelola Mori Coffee
                @endif
            </h2>

            <p class="text-muted">
                @if($lang == 'en')
                    Manage your cafe operations from one place.
                @else
                    Kelola operasional cafe melalui satu tempat.
                @endif
            </p>

        </div>

        <div class="row g-4">

            {{-- CATEGORY --}}
            <div class="col-md-6 col-lg-3">
                <div class="management-card">

                    <div class="management-icon">📂</div>

                    <h5>
                        @if($lang == 'en')
                            Categories
                        @else
                            Kategori
                        @endif
                    </h5>

                    <p>
                        @if($lang == 'en')
                            Organize coffee, non-coffee, and food categories.
                        @else
                            Kelola kategori kopi, non-kopi, dan makanan.
                        @endif
                    </p>

                    <a href="{{ route('categories.index') }}"
                       class="management-link">
                        @if($lang == 'en')
                            MANAGE CATEGORIES →
                        @else
                            KELOLA KATEGORI →
                        @endif
                    </a>

                </div>
            </div>


            {{-- PRODUCTS --}}
            <div class="col-md-6 col-lg-3">
                <div class="management-card">

                    <div class="management-icon">☕</div>

                    <h5>
                        @if($lang == 'en')
                            Products
                        @else
                            Menu Produk
                        @endif
                    </h5>

                    <p>
                        @if($lang == 'en')
                            Manage menu names, prices, and availability.
                        @else
                            Kelola nama menu, harga, dan ketersediaan.
                        @endif
                    </p>

                    <a href="{{ route('products.index') }}"
                       class="management-link">
                        @if($lang == 'en')
                            MANAGE MENU →
                        @else
                            KELOLA MENU →
                        @endif
                    </a>

                </div>
            </div>


            {{-- CUSTOMERS --}}
            <div class="col-md-6 col-lg-3">
                <div class="management-card">

                    <div class="management-icon">👥</div>

                    <h5>
                        @if($lang == 'en')
                            Customers
                        @else
                            Pelanggan
                        @endif
                    </h5>

                    <p>
                        @if($lang == 'en')
                            Maintain customer information and records.
                        @else
                            Kelola informasi dan data pelanggan.
                        @endif
                    </p>

                    <a href="{{ route('customers.index') }}"
                       class="management-link">
                        @if($lang == 'en')
                            MANAGE CUSTOMERS →
                        @else
                            KELOLA PELANGGAN →
                        @endif
                    </a>

                </div>
            </div>


            {{-- ORDERS --}}
            <div class="col-md-6 col-lg-3">
                <div class="management-card">

                    <div class="management-icon">🧾</div>

                    <h5>
                        @if($lang == 'en')
                            Orders
                        @else
                            Pesanan
                        @endif
                    </h5>

                    <p>
                        @if($lang == 'en')
                            Create and review customer transactions.
                        @else
                            Buat dan lihat transaksi pelanggan.
                        @endif
                    </p>

                    <a href="{{ route('orders.index') }}"
                       class="management-link">
                        @if($lang == 'en')
                            MANAGE ORDERS →
                        @else
                            KELOLA PESANAN →
                        @endif
                    </a>

                </div>
            </div>

        </div>

    </section>


    {{-- FOOTER --}}
    <footer class="mori-footer">

        MORI COFFEE

        <div class="mt-2">
            @if($lang == 'en')
                Rooted in Nature · Made for Moments
            @else
                Berakar pada Alam · Diciptakan untuk Momen
            @endif
        </div>

    </footer>

</div>

@endsection