@extends('layouts.app')

@section('title', 'Lupa Password - KursusKu')

@section('content')
<div class="row justify-content-center auth-wrap">
    <div class="col-lg-6 col-xl-5">
        <div class="form-glass auth-card p-4 p-md-5">
            <span class="badge-accent mb-3">Pemulihan</span>
            <h1 class="h3 mb-2 fw-bold">Lupa password?</h1>
            <p class="text-secondary mb-4">
                Masukkan email akun Anda. Kami akan membuat tautan untuk mengatur ulang password.
            </p>

            <form method="POST" action="{{ route('password.email') }}" novalidate>
                @csrf
                <div class="mb-4">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Masukkan email akun" autocomplete="email" autofocus required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-accent w-100">Kirim Tautan Reset</button>
            </form>

            <div class="text-center mt-4 auth-links">
                <a href="{{ route('login') }}" class="link-accent">&larr; Kembali ke Masuk</a>
            </div>
        </div>
    </div>
</div>
@endsection
