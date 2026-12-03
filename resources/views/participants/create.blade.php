@extends('layouts.app')

@section('title', 'Tambah Participant - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0 fw-bold">Tambah Participant</h1>
            <a href="{{ route('participants.index') }}" class="btn btn-outline-light">Kembali</a>
        </div>

        <form method="POST" action="{{ route('participants.store') }}" enctype="multipart/form-data" class="form-glass p-4 p-md-5" novalidate>
            @csrf

            <div class="mb-3">
                <label class="form-label" for="name">Nama Lengkap *</label>
                <input class="form-control @error('name') is-invalid @enderror"
                       id="name" name="name" value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email *</label>
                <input class="form-control @error('email') is-invalid @enderror"
                       id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="phone">No. HP</label>
                <input class="form-control @error('phone') is-invalid @enderror"
                       id="phone" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 081234567890">
                @error('phone') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="photo">Foto Participant (JPG/JPEG/PNG/WEBP)</label>
                <input class="form-control @error('photo') is-invalid @enderror"
                       id="photo" type="file" name="photo"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                       data-photo-preview="#create-participant-preview">
                @error('photo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                <div class="form-text text-secondary">Maksimal 2 MB. Jika kosong, sistem menampilkan default avatar.</div>
            </div>

            <div class="mb-4 d-flex align-items-center gap-3">
                <img id="create-participant-preview"
                     src="{{ asset('images/default-avatar.svg') }}"
                     alt="Preview foto participant"
                     class="participant-avatar-lg">
                <span class="small text-secondary">Pratinjau foto participant</span>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-accent" type="submit">Simpan Participant</button>
                <a class="btn btn-outline-light" href="{{ route('participants.index') }}">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
