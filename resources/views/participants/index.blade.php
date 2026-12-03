@extends('layouts.app')

@section('title', 'Kelola Participant - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <span class="badge-accent mb-2">Staff Participant Management</span>
        <h1 class="h3 mb-1 mt-2 fw-bold">Kelola Participant</h1>
        <p class="text-secondary mb-0">
            Admin dan Operator dapat menambah dan memperbarui data participant. Aksi delete hanya tersedia untuk Admin.
        </p>
    </div>
    <a href="{{ route('participants.create') }}" class="btn btn-accent">+ Tambah Participant</a>
</div>

<div class="form-glass p-3 p-md-4 mb-3">
    <form method="GET" action="{{ route('participants.index') }}" class="row g-2 align-items-end">
        <div class="col-md-8">
            <label for="search-participant" class="form-label mb-1">Cari Participant</label>
            <input id="search-participant"
                   type="search"
                   name="q"
                   value="{{ $search }}"
                   class="form-control"
                   placeholder="Cari nama, email, atau nomor HP...">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-accent flex-grow-1">Cari</button>
            <a href="{{ route('participants.index') }}" class="btn btn-outline-light">Reset</a>
        </div>
    </form>
</div>

<div class="form-glass p-0">
    <div class="table-responsive">
        <table class="table table-dark table-striped mb-0 align-middle">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Course</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($participants as $participant)
                    <tr>
                        <td>
                            <img src="{{ $participant->photo_url }}"
                                 alt="Foto {{ $participant->name }}"
                                 class="participant-avatar-sm">
                        </td>
                        <td class="fw-bold">{{ $participant->name }}</td>
                        <td>{{ $participant->email }}</td>
                        <td>{{ $participant->phone ?: '-' }}</td>
                        <td>
                            <span class="seat-pill mt-0 ok">{{ $participant->enrollments_count }} course</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('participants.show', $participant) }}"
                                   class="btn btn-sm btn-outline-info">
                                    Detail
                                </a>

                                <a href="{{ route('participants.edit', $participant) }}"
                                   class="btn btn-sm btn-outline-warning">
                                    Edit
                                </a>

                                @if (auth()->user()->isAdmin())
                                    <form method="POST"
                                          action="{{ route('participants.destroy', $participant) }}"
                                          onsubmit="return confirm('Hapus participant {{ $participant->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-secondary">
                            Belum ada data participant yang sesuai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($participants->hasPages())
        <div class="p-3 border-top border-secondary-subtle d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-secondary">
                Halaman {{ $participants->currentPage() }} dari {{ $participants->lastPage() }}
            </small>
            <div>
                {{ $participants->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
