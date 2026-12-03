@extends('layouts.app')

@section('title', auth()->check() && auth()->user()->isStaff() ? 'Kelola Course - KursusKu' : 'Daftar Kursus - KursusKu')

@section('content')
<div class="row align-items-center mb-3 g-3">
    <div class="col-md-8">
        @auth
            @if (auth()->user()->isStaff())
                <span class="badge-accent mb-2">Staff Course Management</span>
                <h1 class="h3 mb-1 mt-2 fw-bold">Kelola Course</h1>
                <p class="text-secondary mb-0">
                    Admin dan Operator dapat memperbarui course. Aksi delete hanya tersedia untuk Admin.
                </p>
                <a href="{{ route('courses.create') }}" class="btn btn-accent mt-3">+ Tambah Course</a>
            @else
                <h1 class="h3 mb-1 fw-bold">Daftar Kursus</h1>
                <p class="text-secondary mb-0">Data diambil dari MySQL melalui Eloquent (10 data per halaman).</p>
            @endif
        @else
            <h1 class="h3 mb-1 fw-bold">Daftar Kursus</h1>
            <p class="text-secondary mb-0">Pilih kursus berstatus Open untuk mendaftar secara mandiri tanpa login.</p>
            <a href="{{ route('public.register.create') }}" class="btn btn-accent mt-3">Form Pendaftaran Mandiri</a>
        @endauth
    </div>
    <div class="col-md-4">
        <div class="persona-art-frame">
            <span class="persona-tag">{{ auth()->check() && auth()->user()->isStaff() ? auth()->user()->roleLabel() : 'Skills' }}</span>
            <img src="{{ asset('images/persona/skills-character.jpg') }}" alt="Karakter kursus">
        </div>
    </div>
</div>

{{-- Form GET Search & Filter Status (tetap bekerja tanpa JavaScript) --}}
<div class="form-glass p-3 p-md-4 mb-3">
    <form id="course-filter-form" method="GET" action="{{ route('courses.index') }}" class="row g-2 align-items-end">
        <div class="col-md-6">
            <label for="live-search" class="form-label mb-1">Cari Course</label>
            <input id="live-search"
                   type="search"
                   name="q"
                   value="{{ $search }}"
                   class="form-control"
                   placeholder="Contoh: PHP, Laravel, SQL">
        </div>
        <div class="col-md-3">
            <label for="status-filter" class="form-label mb-1">Status</label>
            <select id="status-filter" name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="open" @selected($status === 'open')>Open</option>
                <option value="closed" @selected($status === 'closed')>Closed</option>
                <option value="draft" @selected($status === 'draft')>Draft</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-accent flex-grow-1">Cari</button>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-light">Reset</a>
        </div>
    </form>

    <div id="search-feedback" class="small mt-2 d-none" aria-live="polite"></div>
</div>

@include('courses._results')
@endsection
