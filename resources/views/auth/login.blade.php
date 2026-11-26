@extends('layouts.app')

@section('title', 'Masuk - KursusKu')

@section('content')
<div class="row justify-content-center align-items-center g-4 auth-wrap">
    <div class="col-lg-4 d-none d-lg-block">
        <div class="persona-art-frame">
            <span class="persona-tag">Login</span>
            <img src="{{ asset('images/persona/contact-character.jpg') }}" alt="Karakter halaman masuk">
        </div>
    </div>

    <div class="col-lg-6 col-xl-5">
        <div class="form-glass auth-card p-4 p-md-5">
            <span class="badge-accent mb-3">Akses Akun</span>
            <h1 class="h3 mb-2 fw-bold">Selamat datang 👋</h1>
            <p class="text-secondary mb-4">Masuk dengan username atau email untuk melanjutkan.</p>

            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="login" class="form-label">Username / Email</label>
                    <input type="text" id="login" name="login" value="{{ old('login') }}"
                           class="form-control @error('login') is-invalid @enderror"
                           placeholder="Masukkan username atau email"
                           autocomplete="username" autofocus required>
                    @error('login')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password"
                               autocomplete="current-password" required>
                        {{-- Fitur hiding password: tombol Lihat / Sembunyikan (resources/js/app.js) --}}
                        <button type="button" class="btn btn-toggle-password"
                                data-toggle-password="#password"
                                aria-label="Lihat password" aria-pressed="false">Lihat</button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1"
                               @checked(old('remember'))>
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="link-accent">Lupa password?</a>
                </div>

                <button type="submit" class="btn btn-accent w-100">Masuk</button>
            </form>

            <div class="text-center mt-4 auth-links">
                <p class="mb-1">Belum punya akun? <a href="{{ route('register') }}" class="link-accent">Daftar sekarang</a></p>
                <a href="{{ route('home') }}" class="link-accent">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection
