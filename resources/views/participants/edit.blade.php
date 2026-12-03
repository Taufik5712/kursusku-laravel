@extends('layouts.app')

@section('title', 'Edit Participant - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0 fw-bold">Edit Participant</h1>
            <a href="{{ route('participants.show', $participant) }}" class="btn btn-outline-light">Batal</a>
        </div>

        <form method="POST" action="{{ route('participants.update', $participant) }}" enctype="multipart/form-data" class="form-glass p-4 p-md-5" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label" for="name">Nama Lengkap *</label>
                <input class="form-control @error('name') is-invalid @enderror"
                       id="name" name="name" value="{{ old('name', $participant->name) }}" required>
                @error('name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email *</label>
                <input class="form-control @error('email') is-invalid @enderror"
                       id="email" type="email" name="email" value="{{ old('email', $participant->email) }}" required>
                @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="phone">No. HP</label>
                <input class="form-control @error('phone') is-invalid @enderror"
                       id="phone" name="phone" value="{{ old('phone', $participant->phone) }}">
                @error('phone') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="photo">Ganti Foto Participant (JPG/JPEG/PNG/WEBP)</label>
                <input class="form-control @error('photo') is-invalid @enderror"
                       id="photo" type="file" name="photo"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                       data-photo-preview="#edit-participant-preview">
                @error('photo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4 d-flex align-items-center gap-3 flex-wrap">
                <img id="edit-participant-preview"
                     src="{{ $participant->photo_url }}"
                     alt="Foto {{ $participant->name }}"
                     class="participant-avatar-lg">
                <div>
                    <div class="small text-secondary mb-1">
                        Status foto saat ini:
                        <strong>{{ $participant->hasCustomPhoto() ? 'Foto Kustom Terpasang' : 'Default Avatar' }}</strong>
                    </div>
                    @if ($participant->hasCustomPhoto())
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1">
                            <label class="form-check-label small" for="remove_photo">
                                Hapus foto kustom (kembalikan ke default avatar)
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a class="btn btn-outline-light" href="{{ route('participants.show', $participant) }}">Batal</a>
                <button class="btn btn-accent" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
