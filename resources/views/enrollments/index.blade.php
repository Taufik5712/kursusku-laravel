@extends('layouts.app')

@section('title', 'Laporan Enrollment - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-1 fw-bold">Laporan Enrollment</h1>
        <p class="text-secondary mb-0">
            Data gabungan participant, course, tanggal mulai, dan status pendaftaran.
        </p>
    </div>
    @auth
        @if (auth()->user()->isStaff())
            <a href="{{ route('enrollments.create') }}" class="btn btn-accent">+ Tambah Enrollment</a>
        @endif
    @else
        <a href="{{ route('public.register.create') }}" class="btn btn-accent">Form Pendaftaran Visitor</a>
    @endauth
</div>

<div class="form-glass p-0">
    <div class="table-responsive">
        <table class="table table-dark mb-0 align-middle">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Participant</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Tanggal Mulai</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td>
                            <img src="{{ $enrollment->participant->photo_url }}"
                                 alt="Foto {{ $enrollment->participant->name }}"
                                 class="participant-avatar-sm">
                        </td>
                        <td class="fw-bold">{{ $enrollment->participant->name }}</td>
                        <td>{{ $enrollment->participant->email }}</td>
                        <td>{{ $enrollment->course->code }} - {{ $enrollment->course->name }}</td>
                        <td>{{ $enrollment->course->start_date?->format('d-m-Y') }}</td>
                        <td><span class="seat-pill mt-0 ok">{{ ucfirst($enrollment->status) }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">
                            Belum ada enrollment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
