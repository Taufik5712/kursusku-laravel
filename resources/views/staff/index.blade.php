@extends('layouts.app')

@section('title', 'Kelola Akun Staff - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <span class="badge-accent mb-2">Role Based Access Control</span>
        <h1 class="h3 mb-1 mt-2 fw-bold">Kelola Akun Staff (Admin &amp; Operator)</h1>
        <p class="text-secondary mb-0">Halaman ini hanya dapat diakses oleh pengguna dengan role <strong>Admin</strong>.</p>
    </div>
    <a href="{{ route('staff.create') }}" class="btn btn-accent">+ Tambah Akun Staff</a>
</div>

<div class="form-glass p-0 mb-4">
    <div class="table-responsive">
        <table class="table table-dark table-striped mb-0 align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Login Terakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($staffMembers as $member)
                    <tr>
                        <td class="fw-bold">
                            {{ $member->name }}
                            @if ($member->id === auth()->id())
                                <span class="badge bg-light text-dark ms-1">Anda</span>
                            @endif
                        </td>
                        <td><code>{{ $member->username }}</code></td>
                        <td>{{ $member->email }}</td>
                        <td>
                            <span class="seat-pill mt-0 {{ $member->isAdmin() ? 'full' : 'ok' }}">
                                {{ $member->roleLabel() }}
                            </span>
                        </td>
                        <td>
                            <span class="seat-pill mt-0 {{ $member->status === 'aktif' ? 'ok' : 'low' }}">
                                {{ ucfirst($member->status) }}
                            </span>
                        </td>
                        <td>{{ $member->last_login_at ? $member->last_login_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' : '-' }}</td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('staff.edit', $member) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                @if ($member->id !== auth()->id())
                                    <form method="POST"
                                          action="{{ route('staff.destroy', $member) }}"
                                          onsubmit="return confirm('Hapus akun staff {{ $member->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">Belum ada data akun staff.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="form-glass p-4">
    <span class="text-uppercase small fw-bold text-danger">Role Based Access Control</span>
    <h2 class="h4 fw-bold mt-1 mb-3">Matriks Hak Akses Admin vs Operator</h2>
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
@endsection
