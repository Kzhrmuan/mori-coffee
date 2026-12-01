<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - Mori Coffee</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f2eee5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 40px rgba(45, 35, 25, 0.10);
        }

        .logo {
            width: 125px;
            height: 125px;
            object-fit: contain;
        }

        .brand-name {
            font-family: Georgia, serif;
            font-size: 30px;
            letter-spacing: 2px;
            color: #30271f;
        }

        .brand-tagline {
            color: #8b8175;
            font-size: 13px;
            letter-spacing: 2px;
        }

        .form-label {
            font-weight: 600;
            color: #40372f;
        }

        .form-control {
            padding: 11px 13px;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #8b7760;
            box-shadow: 0 0 0 0.2rem rgba(139, 119, 96, 0.15);
        }

        .btn-login {
            background: #30271f;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #514235;
            color: white;
        }

        .footer-text {
            color: #9b9185;
            font-size: 12px;
        }
    </style>
</head>

<body>

<div class="container px-3">

    <div class="card login-card mx-auto">

        <div class="card-body p-4 p-md-5">

            {{-- Logo dan Brand --}}
            <div class="text-center mb-4">

                <img src="{{ asset('images/logomoricoffee1.png') }}"
                     alt="Mori Coffee Logo"
                     class="logo">

                <h1 class="brand-name fw-bold mt-2">
                    MORI COFFEE
                </h1>

                <p class="brand-tagline mb-0">
                    A MOMENT FOR YOURSELF
                </p>

                <hr class="mt-4 mb-4">
            </div>

            {{-- Judul Login --}}
            <div class="mb-4">
              
                <p class="text-muted text-center small">
                    Silakan login untuk mengakses sistem Mori Coffee.
                </p>
            </div>

            {{-- Error Login --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Form Login --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Masukkan email"
                           autocomplete="email"
                           required>

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-4">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password"
                           autocomplete="current-password"
                           required>

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Tombol Login --}}
                <button type="submit" class="btn btn-login w-100">
                    Login
                </button>

            </form>

            {{-- Footer --}}
            <div class="text-center mt-4">
                <p class="footer-text mb-0">
                    &copy; {{ date('Y') }} Mori Coffee
                </p>
            </div>

        </div>
    </div>

</div>

</body>
</html>
```