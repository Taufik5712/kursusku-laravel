<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StaffController extends Controller
{
    /**
     * Daftar akun staff (Admin & Operator) + Matriks RBAC.
     * Route dilindungi middleware role:admin.
     */
    public function index()
    {
        $staffMembers = User::whereIn('role', ['admin', 'operator'])
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        return view('staff.index', compact('staffMembers'));
    }

    public function create()
    {
        return view('staff.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash', 'unique:users,username'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone'    => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'position' => ['nullable', 'string', 'max:100'],
            'role'     => ['required', Rule::in(['admin', 'operator'])],
            'status'   => ['required', Rule::in(['aktif', 'nonaktif'])],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ], [
            'name.required'       => 'Nama lengkap wajib diisi.',
            'username.required'   => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip (-), dan garis bawah (_).',
            'username.unique'     => 'Username sudah digunakan.',
            'email.required'      => 'Email wajib diisi.',
            'email.email'         => 'Format email tidak valid.',
            'email.unique'        => 'Email sudah digunakan.',
            'role.in'             => 'Role hanya boleh Admin atau Operator.',
            'status.in'           => 'Status hanya boleh Aktif atau Nonaktif.',
            'password.required'   => 'Password wajib diisi.',
            'password.confirmed'  => 'Konfirmasi password tidak cocok.',
            'password.min'        => 'Password minimal 8 karakter.',
            'password.mixed'      => 'Password harus mengandung huruf besar dan huruf kecil.',
            'password.numbers'    => 'Password harus mengandung angka.',
        ]);

        $user = new User();
        $user->forceFill([
            'name'        => $data['name'],
            'username'    => $data['username'],
            'email'       => $data['email'],
            'phone'       => $data['phone'] ?? null,
            'position'    => $data['position'] ?? ($data['role'] === 'admin' ? 'Administrator Sistem' : 'Staff Operator'),
            'institution' => 'KursusKu',
            'role'        => $data['role'],
            'status'      => $data['status'],
            'password'    => $data['password'],
        ])->save();

        return to_route('staff.index')
            ->with('success', 'Akun ' . ucfirst($data['role']) . ' (' . $user->name . ') berhasil ditambahkan.');
    }

    public function edit(User $staff)
    {
        abort_unless($staff->isStaff(), 404);

        return view('staff.edit', ['member' => $staff]);
    }

    public function update(Request $request, User $staff)
    {
        abort_unless($staff->isStaff(), 404);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash', Rule::unique('users', 'username')->ignore($staff->id)],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->id)],
            'phone'    => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'position' => ['nullable', 'string', 'max:100'],
            'role'     => ['required', Rule::in(['admin', 'operator'])],
            'status'   => ['required', Rule::in(['aktif', 'nonaktif'])],
            'password' => ['nullable', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Username sudah dipakai akun lain.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah dipakai akun lain.',
            'role.in'            => 'Role tidak valid.',
            'status.in'          => 'Status tidak valid.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.mixed'     => 'Password harus mengandung huruf besar dan huruf kecil.',
            'password.numbers'   => 'Password harus mengandung angka.',
        ]);

        if ($request->user()->id === $staff->id && ($data['role'] !== 'admin' || $data['status'] !== 'aktif')) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Anda tidak dapat menurunkan role atau menonaktifkan akun Admin yang sedang Anda gunakan.']);
        }

        $fields = [
            'name'     => $data['name'],
            'username' => $data['username'],
            'email'    => $data['email'],
            'phone'    => $data['phone'] ?? null,
            'position' => $data['position'] ?? null,
            'role'     => $data['role'],
            'status'   => $data['status'],
        ];

        if (! empty($data['password'])) {
            $fields['password'] = $data['password'];
        }

        $staff->forceFill($fields)->save();

        return to_route('staff.index')
            ->with('success', 'Data akun staff (' . $staff->name . ') berhasil diperbarui.');
    }

    public function destroy(Request $request, User $staff)
    {
        abort_unless($staff->isStaff(), 404);

        if ($request->user()->id === $staff->id) {
            return to_route('staff.index')
                ->withErrors(['staff' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif login.']);
        }

        $name = $staff->name;
        $staff->delete();

        return to_route('staff.index')
            ->with('success', "Akun staff ({$name}) berhasil dihapus.");
    }
}
