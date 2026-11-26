@extends('layouts.app')

@section('title', 'Daftar Akun - KursusKu')

@section('content')
<div class="row justify-content-center align-items-center g-4 auth-wrap">
    <div class="col-lg-4 d-none d-lg-block">
        <div class="persona-art-frame">
            <span class="persona-tag">Join</span>
            <img src="{{ asset('images/persona/about-character.jpg') }}" alt="Karakter halaman daftar">
        </div>
    </div>

    <div class="col-lg-6 col-xl-5">
        <div class="form-glass auth-card p-4 p-md-5">
            <span class="badge-accent mb-3">Akun Baru</span>
            <h1 class="h3 mb-2 fw-bold">Buat akun</h1>
            <p class="text-secondary mb-4">Isi data berikut untuk mulai memakai KursusKu.</p>

            <form method="POST" action="{{ route('register.store') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           autocomplete="name" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror"
                           autocomplete="username" required>
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           autocomplete="email" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               autocomplete="new-password" required>
                        <button type="button" class="btn btn-toggle-password"
                                data-toggle-password="#password"
                                aria-label="Lihat password" aria-pressed="false">Lihat</button>
                    </div>
                    @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    <div class="form-text auth-hint">Minimal 8 karakter, kombinasi huruf besar-kecil dan angka.</div>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Ulangi Password</label>
                    <div class="input-group">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control" autocomplete="new-password" required>
                        <button type="button" class="btn btn-toggle-password"
                                data-toggle-password="#password_confirmation"
                                aria-label="Lihat password" aria-pressed="false">Lihat</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-accent w-100">Daftar</button>
            </form>

            <div class="text-center mt-4 auth-links">
                <p class="mb-1">Sudah punya akun? <a href="{{ route('login') }}" class="link-accent">Masuk</a></p>
                <a href="{{ route('home') }}" class="link-accent">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection
