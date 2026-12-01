
@extends('layouts.app')

@section('title', 'Profil - Mori Coffee')

@section('content')

<div class="container py-3">

    <div class="mb-4">
        <h2 class="fw-bold">Profil Saya</h2>
        <p class="text-muted">
            Kelola informasi akun Mori Coffee Anda.
        </p>
    </div>

    <div class="row g-4">

        {{-- Informasi Akun --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-4">

                    <div class="mb-3">
                        <img src="{{ asset('images/logomoricoffee1.png') }}"
                             alt="Mori Coffee"
                             style="width: 100px; height: 100px; object-fit: contain;">
                    </div>

                    <h4 class="fw-bold">
                        {{ auth()->user()->name }}
                    </h4>

                    <span class="badge bg-dark">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>

                    <hr>

                    <div class="text-start">
                        <p class="mb-1 text-muted small">Email akun</p>
                        <p class="fw-semibold">
                            {{ auth()->user()->email }}
                        </p>

                        <p class="mb-1 text-muted small">Role</p>
                        <p class="fw-semibold">
                            {{ ucfirst(auth()->user()->role) }}
                        </p>
                    </div>

                </div>
            </div>

        </div>

        {{-- Form Pengaturan --}}
        <div class="col-lg-8">

            {{-- Ubah Nama --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-1">
                        Ubah Nama
                    </h5>

                    <p class="text-muted small mb-4">
                        Perbarui nama yang ditampilkan pada akun Anda.
                    </p>

                    <form method="POST"
                          action="{{ route('profile.updateName') }}">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', auth()->user()->name) }}"
                                   required>

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-dark">
                            Simpan Nama
                        </button>

                    </form>

                </div>
            </div>

            {{-- Ubah Password --}}
            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-1">
                        Ubah Password
                    </h5>

                    <p class="text-muted small mb-4">
                        Gunakan password lama untuk membuat password baru.
                    </p>

                    <form method="POST"
                          action="{{ route('profile.updatePassword') }}">

                        @csrf
                        @method('PUT')

                        {{-- Password Lama --}}
                        <div class="mb-3">
                            <label for="current_password" class="form-label">
                                Password Lama
                            </label>

                            <input type="password"
                                   id="current_password"
                                   name="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror"
                                   required>

                            @error('current_password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Password Baru --}}
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Password Baru
                            </label>

                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   minlength="8"
                                   required>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Minimal 8 karakter.
                            </small>
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">
                                Konfirmasi Password Baru
                            </label>

                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   class="form-control"
                                   minlength="8"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-dark">
                            Simpan Password
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection
