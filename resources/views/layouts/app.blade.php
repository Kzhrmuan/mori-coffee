<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Mori Coffee')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background-color: #252522 !important;
        }

        .navbar-brand {
            color: #f4efe5 !important;
            font-size: 1.15rem;
            letter-spacing: 0.5px;
        }

        .navbar-brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
            border-radius: 50%;
        }

        .navbar-nav .nav-link {
            color: #c9c7c0;
            transition: 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: #ffffff;
        }

        .navbar-nav .nav-link.active {
            color: #ffffff;
            font-weight: 600;
        }

        /* User info */
        .user-info {
            color: #c9c7c0;
            font-size: 14px;
        }

        /* Content */
        .main-container {
            padding-top: 25px;
            padding-bottom: 40px;
        }

        /* Alert */
        .alert {
            border-radius: 8px;
        }

        /* Buttons */
        .btn {
            border-radius: 6px;
        }

        /* Tables and Cards */
        .card {
            border-radius: 12px;
        }

        /* Mobile navbar */
        @media (max-width: 991px) {
            .navbar-nav {
                padding-top: 10px;
                padding-bottom: 10px;
            }

            .user-section {
                padding-top: 10px;
                padding-bottom: 10px;
                border-top: 1px solid #444;
                margin-top: 10px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">

        {{-- Logo dan Nama Brand --}}
        <a class="navbar-brand d-flex align-items-center gap-2"
           href="{{ url('/dashboard') }}">

            <img src="{{ asset('images/logomoricoffee.png') }}"
                 alt="Mori Coffee Logo">

            <span class="fw-semibold">Mori Coffee</span>
        </a>

        {{-- Tombol Navbar Mobile --}}
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu"
                aria-controls="menu"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Menu Navbar --}}
        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav me-auto ms-lg-3">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}"
                       href="{{ url('/dashboard') }}">
                        Dashboard
                    </a>
                </li>

                {{-- Kategori --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('categories*') ? 'active' : '' }}"
                       href="{{ url('/categories') }}">
                        Kategori
                    </a>
                </li>

                {{-- Menu Produk --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('products*') ? 'active' : '' }}"
                       href="{{ url('/products') }}">
                        Menu
                    </a>
                </li>

                {{-- Pelanggan --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('customers*') ? 'active' : '' }}"
                       href="{{ url('/customers') }}">
                        Pelanggan
                    </a>
                </li>

                {{-- Pesanan --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('orders*') ? 'active' : '' }}"
                       href="{{ url('/orders') }}">
                        Pesanan
                    </a>
                </li>

                {{-- Profil --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('profile*') ? 'active' : '' }}"
                       href="{{ route('profile.index') }}">
                        Profil
                    </a>
                </li>

            </ul>

            {{-- Informasi User dan Logout --}}
            <div class="user-section d-flex align-items-center gap-3">

                <span class="user-info">
                    {{ auth()->user()->name }}
                    ({{ auth()->user()->role }})
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>

            </div>

        </div>
    </div>
</nav>

{{-- Konten Halaman --}}
<div class="container main-container">

    {{-- Notifikasi Berhasil --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>

        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show"
             role="alert">

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>

        </div>
    @endif

    {{-- Isi halaman --}}
    @yield('content')

</div>

{{-- Bootstrap --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>