@extends('layouts.app')

@section('title', 'Detail Participant - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-1 fw-bold">Detail Participant</h1>
        <p class="text-secondary mb-0">{{ $participant->name }} ({{ $participant->email }})</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('participants.index') }}" class="btn btn-outline-light">Kembali</a>
        <a href="{{ route('participants.edit', $participant) }}" class="btn btn-accent">Edit</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="form-glass p-4 text-center">
            <img src="{{ $participant->photo_url }}"
                 alt="Foto {{ $participant->name }}"
                 class="participant-avatar-xl mb-3">
            <h2 class="h5 mb-1">{{ $participant->name }}</h2>
            <p class="text-secondary small mb-2">{{ $participant->email }}</p>
            <span class="seat-pill mt-0 {{ $participant->hasCustomPhoto() ? 'ok' : 'low' }}">
                {{ $participant->hasCustomPhoto() ? 'Foto Terpasang' : 'Default Avatar' }}
            </span>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="form-glass p-4 mb-4">
            <h2 class="h5 mb-3">Informasi Participant</h2>
            <dl class="row mb-0">
                <dt class="col-sm-4 text-secondary">Nama Lengkap</dt>
                <dd class="col-sm-8">{{ $participant->name }}</dd>

                <dt class="col-sm-4 text-secondary">Email</dt>
                <dd class="col-sm-8">{{ $participant->email }}</dd>

                <dt class="col-sm-4 text-secondary">No. HP</dt>
                <dd class="col-sm-8">{{ $participant->phone ?: '-' }}</dd>

                <dt class="col-sm-4 text-secondary">Terdaftar Sejak</dt>
                <dd class="col-sm-8">{{ $participant->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</dd>
            </dl>
        </div>

        <div class="form-glass p-0">
            <div class="px-4 py-3 border-bottom border-secondary-subtle">
                <h2 class="h5 mb-0">Course yang Diikuti ({{ $participant->enrollments->count() }})</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-dark mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Course</th>
                            <th>Tanggal Mulai</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($participant->enrollments as $enrollment)
                            <tr>
                                <td><span class="course-code">{{ $enrollment->course->code }}</span></td>
                                <td>{{ $enrollment->course->name }}</td>
                                <td>{{ $enrollment->course->start_date?->format('d/m/Y') }}</td>
                                <td><span class="seat-pill mt-0 ok">{{ ucfirst($enrollment->status) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-3">
                                    Participant ini belum terdaftar pada course mana pun.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
