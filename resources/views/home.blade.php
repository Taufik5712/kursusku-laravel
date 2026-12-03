@extends('layouts.app')

@section('title', 'Beranda - KursusKu')

@section('content')
<section class="hero-glass mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge-accent mb-3">Kursus teknologi untuk mahasiswa</span>
            <h1 class="display-5 fw-bold mt-3">Belajar lebih terarah bersama {{ $siteName }}</h1>
            <p class="lead text-secondary">
                Pilih kursus berstatus open, cek ketersediaan kursi secara langsung, lalu isi formulir pendaftaran mandiri tanpa perlu login.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('public.register.create') }}" class="btn btn-accent">Daftar Kursus (Visitor)</a>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-light">Jelajahi Katalog</a>
            </div>
        </div>
        <div class="col-lg-5 text-center">
            <img src="{{ asset('images/persona/hero-character.jpg') }}" alt="Karakter {{ $siteName }}" class="img-fluid hero-character">
        </div>
    </div>
</section>

{{-- Dashboard Count (Total Course, Open Course, Participant, Enrollment) --}}
<section class="mb-5" aria-label="Ringkasan Data Sistem">
    <div class="row g-3">
        <div class="col-6 col-lg-3">
            <a href="{{ route('courses.index') }}" class="stat-card d-block">
                <span class="stat-label">Total Course</span>
                <div class="stat-value">{{ $stats['total_courses'] }}</div>
                <span class="stat-hint">Semua status katalog</span>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('courses.index', ['status' => 'open']) }}" class="stat-card d-block">
                <span class="stat-label">Open Course</span>
                <div class="stat-value">{{ $stats['open_courses'] }}</div>
                <span class="stat-hint">Siap menerima pendaftar</span>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ auth()->check() && auth()->user()->isStaff() ? route('participants.index') : route('public.register.create') }}" class="stat-card d-block">
                <span class="stat-label">Total Participant</span>
                <div class="stat-value">{{ $stats['total_participants'] }}</div>
                <span class="stat-hint">Peserta terdaftar</span>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ route('enrollments.index') }}" class="stat-card d-block">
                <span class="stat-label">Total Enrollment</span>
                <div class="stat-value">{{ $stats['total_enrollments'] }}</div>
                <span class="stat-hint">Transaksi pendaftaran</span>
            </a>
        </div>
    </div>
</section>

<section>
    <h2 class="fw-bold mb-4">Kursus Pilihan</h2>
    <div class="row g-4">
        @foreach ($featured as $course)
            @php
                $remaining = $course['quota'] - $course['registered'];
                $pillClass = $remaining <= 0 ? 'full' : ($remaining <= 3 ? 'low' : 'ok');
                $pillText = $remaining <= 0 ? 'Kuota penuh' : $remaining . ' kursi tersisa';
            @endphp
            <div class="col-md-6 col-lg-4">
                <article class="course-card">
                    <span class="course-code">{{ $course['code'] }}</span>
                    <h3>{{ $course['name'] }}</h3>
                    <p>{{ $course['description'] }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Rp {{ number_format($course['fee'], 0, ',', '.') }}</strong>
                        <span class="seat-pill {{ $pillClass }}">{{ $pillText }}</span>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>
@endsection
