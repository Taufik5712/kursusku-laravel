@extends('layouts.app')

@section('title', 'Edit Akun Staff - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0 fw-bold">Edit Akun Staff: {{ $member->name }}</h1>
            <a href="{{ route('staff.index') }}" class="btn btn-outline-light">Kembali</a>
        </div>

        <form method="POST" action="{{ route('staff.update', $member) }}" class="form-glass auth-card p-4 p-md-5" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Nama Lengkap *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $member->name) }}"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="username" class="form-label">Username *</label>
                    <input type="text" id="username" name="username" value="{{ old('username', $member->username) }}"
                           class="form-control @error('username') is-invalid @enderror" required>
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $member->email) }}"
                           class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label">No. HP</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $member->phone) }}"
                           class="form-control @error('phone') is-invalid @enderror">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="role" class="form-label">Role *</label>
                    <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                        <option value="operator" @selected(old('role', $member->role) === 'operator')>Operator</option>
                        <option value="admin" @selected(old('role', $member->role) === 'admin')>Admin</option>
                    </select>
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label">Status *</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="aktif" @selected(old('status', $member->status) === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status', $member->status) === 'nonaktif')>Nonaktif</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="position" class="form-label">Jabatan</label>
                    <input type="text" id="position" name="position" value="{{ old('position', $member->position) }}"
                           class="form-control @error('position') is-invalid @enderror">
                    @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label">Password Baru (Opsional)</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror">
                        <button type="button" class="btn btn-toggle-password" data-toggle-password="#password">Lihat</button>
                    </div>
                    @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    <div class="form-text auth-hint">Kosongkan jika tidak ingin mengganti password.</div>
                </div>

                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label">Ulangi Password Baru</label>
                    <div class="input-group">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control">
                        <button type="button" class="btn btn-toggle-password" data-toggle-password="#password_confirmation">Lihat</button>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-accent">Simpan Perubahan</button>
                <a href="{{ route('staff.index') }}" class="btn btn-outline-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
