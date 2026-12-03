<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePublicRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim((string) $this->input('email'))),
            ]);
        }

        if ($this->has('name')) {
            $this->merge([
                'name' => trim((string) $this->input('name')),
            ]);
        }

        if ($this->has('phone')) {
            $phone = trim((string) $this->input('phone'));
            $this->merge([
                'phone' => $phone === '' ? null : $phone,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'course_id' => [
                'required',
                'integer',
                Rule::exists('courses', 'id')->where(fn ($q) => $q->where('status', 'open')),
            ],
            'name'  => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Silakan pilih kursus terlebih dahulu.',
            'course_id.exists'   => 'Kursus yang dipilih tidak ditemukan atau statusnya tidak open (closed/draft).',
            'name.required'      => 'Nama lengkap wajib diisi.',
            'name.min'           => 'Nama lengkap minimal 2 karakter.',
            'name.max'           => 'Nama lengkap maksimal 100 karakter.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format alamat email tidak valid.',
            'email.max'          => 'Alamat email maksimal 120 karakter.',
            'phone.regex'        => 'Format No. HP tidak valid (8–20 karakter, boleh angka, +, -, spasi).',
            'phone.max'          => 'No. HP maksimal 20 karakter.',
            'photo.image'        => 'File yang diunggah harus berupa gambar.',
            'photo.mimes'        => 'Foto participant harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'          => 'Ukuran foto participant maksimal 2 MB.',
        ];
    }
}
