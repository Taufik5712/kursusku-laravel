<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('profile.show', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'email'       => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'       => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'position'    => ['nullable', 'string', 'max:100'],
            'institution' => ['nullable', 'string', 'max:100'],
            'bio'         => ['nullable', 'string', 'max:500'],
        ], [
            'name.required'  => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email login wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah dipakai akun lain.',
            'phone.regex'    => 'Nomor HP tidak valid (8-20 digit, boleh diawali +).',
            'bio.max'        => 'Deskripsi maksimal 500 karakter.',
        ]);

        $user->update($data);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        // Error password dikelompokkan di bag "updatePassword" agar tidak bercampur dengan form profil.
        $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', 'different:current_password',
                                   Password::min(8)->mixedCase()->numbers()],
        ], [
            'current_password.required'         => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.required'                 => 'Password baru wajib diisi.',
            'password.confirmed'                => 'Konfirmasi password baru tidak sama.',
            'password.different'                => 'Password baru harus berbeda dari password lama.',
            'password.min'                      => 'Password baru minimal 8 karakter.',
            'password.mixed'                    => 'Password baru harus mengandung huruf besar dan kecil.',
            'password.numbers'                  => 'Password baru harus mengandung angka.',
        ]);

        $request->user()->update(['password' => $request->password]); // otomatis di-hash

        return redirect()->route('profile.show')->with('success', 'Password berhasil diganti.');
    }
}
