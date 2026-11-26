@extends('layouts.app')

@section('title', 'Atur Ulang Password - KursusKu')

@section('content')
<div class="row justify-content-center auth-wrap">
    <div class="col-lg-6 col-xl-5">
        <div class="form-glass auth-card p-4 p-md-5">
            <span class="badge-accent mb-3">Pemulihan</span>
            <h1 class="h3 mb-2 fw-bold">Password baru</h1>
            <p class="text-secondary mb-4">Buat password baru untuk akun Anda.</p>

            <form method="POST" action="{{ route('password.update') }}" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $email) }}"
                           class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password Baru</label>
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

                <button type="submit" class="btn btn-accent w-100">Simpan Password</button>
            </form>
        </div>
    </div>
</div>
@endsection
