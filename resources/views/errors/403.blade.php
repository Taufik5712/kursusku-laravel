@extends('layouts.app')

@section('title', '403 Akses Ditolak - KursusKu')

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-lg-7">
        <div class="form-glass p-4 p-md-5 text-center">
            <span class="badge-accent mb-3">403 Forbidden</span>
            <h1 class="h2 fw-bold mt-2">Akses Ditolak</h1>
            <p class="text-secondary mb-4">
                {{ $exception->getMessage() ?: 'Role akun Anda tidak memiliki izin untuk mengakses halaman atau menjalankan aksi ini.' }}
            </p>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="btn btn-outline-light">Kembali</a>
                <a href="{{ route('home') }}" class="btn btn-accent">Ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection
