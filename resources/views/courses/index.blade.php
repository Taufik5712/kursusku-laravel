@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')
<div class="row align-items-center mb-3 g-3">
    <div class="col-md-8">
        <h1 class="h3 mb-1 fw-bold">Daftar Kursus</h1>
        <p class="text-secondary mb-0">Data diambil dari MySQL melalui Eloquent (10 data per halaman).</p>
        <a href="{{ route('courses.create') }}" class="btn btn-accent mt-3">+ Tambah Kursus</a>
    </div>
    <div class="col-md-4">
        <div class="persona-art-frame">
            <span class="persona-tag">Skills</span>
            <img src="{{ asset('images/persona/skills-character.jpg') }}" alt="Karakter kursus">
        </div>
    </div>
</div>

{{-- Pertemuan 13: Form GET Search & Filter Status (tetap bekerja tanpa JavaScript) --}}
<div class="form-glass p-3 p-md-4 mb-3">
    <form id="course-filter-form" method="GET" action="{{ route('courses.index') }}" class="row g-2 align-items-end">
        <div class="col-md-6">
            <label for="live-search" class="form-label mb-1">Cari Kursus</label>
            <input id="live-search"
                   type="search"
                   name="q"
                   value="{{ $search }}"
                   class="form-control"
                   placeholder="Cari kode atau nama kursus...">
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

    {{-- Feedback loading/error untuk progressive enhancement Ajax --}}
    <div id="search-feedback" class="small mt-2 d-none" aria-live="polite"></div>
</div>

{{-- Partial hasil tabel + pagination (diganti secara dinamis saat Ajax aktif) --}}
@include('courses._results')
@endsection
