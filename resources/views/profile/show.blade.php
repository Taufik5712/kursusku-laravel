@extends('layouts.app')

@section('title', 'Profil Saya - KursusKu')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Profil Saya</h1>
    <p class="text-secondary mb-0">Perbarui identitas, kontak, email login, dan password Anda.</p>
</div>

@if ($user->isStaff())
    <div class="form-glass p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <span class="text-uppercase small fw-bold text-danger">Role Based Access Control</span>
                <h2 class="h4 fw-bold mb-0 mt-1">
                    {{ $user->isAdmin() ? 'Hak akses Admin' : 'Hak akses Operator' }}
                </h2>
            </div>
            @if ($user->isAdmin())
                <a href="{{ route('staff.index') }}" class="btn btn-outline-light">Kelola Akun Staff</a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-dark mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Fitur</th>
                        <th>Admin</th>
                        <th>Operator</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Lihat dashboard &amp; data operasional</td>
                        <td><strong>Ya</strong></td>
                        <td><strong>Ya</strong></td>
                    </tr>
                    <tr>
                        <td>Tambah / edit Course &amp; Participant</td>
                        <td><strong>Ya</strong></td>
                        <td><strong>Ya</strong></td>
                    </tr>
                    <tr>
                        <td>Tambah Enrollment</td>
                        <td><strong>Ya</strong></td>
                        <td><strong>Ya</strong></td>
                    </tr>
                    <tr>
                        <td>Delete Course &amp; Participant</td>
                        <td><strong>Ya</strong></td>
                        <td class="text-secondary">Tidak</td>
                    </tr>
                    <tr>
                        <td>Kelola akun Admin / Operator</td>
                        <td><strong>Ya</strong></td>
                        <td class="text-secondary">Tidak</td>
                    </tr>
                    <tr>
                        <td>Edit profil &amp; password sendiri</td>
                        <td><strong>Ya</strong></td>
                        <td><strong>Ya</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="row g-4">
    {{-- ===== Kolom kiri: Identitas & Kontak ===== --}}
    <div class="col-lg-8">
        <div class="form-glass auth-card p-4">
            <h2 class="h5 mb-3">Identitas &amp; Kontak</h2>

            <form method="POST" action="{{ route('profile.update') }}" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nama Lengkap *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Email Login *</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text auth-hint">Setelah disimpan, email baru digunakan pada login berikutnya.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label">Nomor HP</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="Contoh: 081234567890">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="position" class="form-label">Jabatan</label>
                        <input type="text" id="position" name="position" value="{{ old('position', $user->position) }}"
                               class="form-control @error('position') is-invalid @enderror">
                        @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="institution" class="form-label">Instansi / Unit</label>
                        <input type="text" id="institution" name="institution" value="{{ old('institution', $user->institution) }}"
                               class="form-control @error('institution') is-invalid @enderror">
                        @error('institution') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="bio" class="form-label">Tentang Saya</label>
                        <textarea id="bio" name="bio" rows="4"
                                  class="form-control @error('bio') is-invalid @enderror"
                                  placeholder="Tulis deskripsi singkat (maks. 500 karakter)">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-accent mt-4">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    {{-- ===== Kolom kanan: Informasi, Ganti Password, Keluar ===== --}}
    <div class="col-lg-4">
        <div class="form-glass auth-card p-4 mb-4">
            <h2 class="h5 mb-3">Informasi</h2>
            <dl class="info-list mb-3">
                <div><dt>Username</dt><dd>{{ $user->username ?? '-' }}</dd></div>
                <div><dt>Role</dt><dd>{{ $user->roleLabel() }}</dd></div>
                <div><dt>Status</dt><dd>{{ ucfirst($user->status) }}</dd></div>
                <div>
                    <dt>Login terakhir</dt>
                    <dd>{{ $user->last_login_at ? $user->last_login_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' : '-' }}</dd>
                </div>
            </dl>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-accent w-100">Keluar</button>
            </form>
        </div>

        <div class="form-glass auth-card p-4">
            <h2 class="h5 mb-1">Ganti Password</h2>
            <p class="auth-hint small mb-3">Password baru minimal 8 karakter, kombinasi huruf besar-kecil dan angka.</p>

            <form method="POST" action="{{ route('profile.password') }}" novalidate>
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label">Password Saat Ini</label>
                    <div class="input-group">
                        <input type="password" id="current_password" name="current_password"
                               class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                               autocomplete="current-password" required>
                        <button type="button" class="btn btn-toggle-password"
                                data-toggle-password="#current_password"
                                aria-label="Lihat password" aria-pressed="false">Lihat</button>
                    </div>
                    @error('current_password', 'updatePassword')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label">Password Baru</label>
                    <div class="input-group">
                        <input type="password" id="new_password" name="password"
                               class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                               autocomplete="new-password" required>
                        <button type="button" class="btn btn-toggle-password"
                                data-toggle-password="#new_password"
                                aria-label="Lihat password" aria-pressed="false">Lihat</button>
                    </div>
                    @error('password', 'updatePassword')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="new_password_confirmation" class="form-label">Ulangi Password Baru</label>
                    <div class="input-group">
                        <input type="password" id="new_password_confirmation" name="password_confirmation"
                               class="form-control" autocomplete="new-password" required>
                        <button type="button" class="btn btn-toggle-password"
                                data-toggle-password="#new_password_confirmation"
                                aria-label="Lihat password" aria-pressed="false">Lihat</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-accent w-100">Ganti Password</button>
            </form>
        </div>
    </div>
</div>
@endsection
