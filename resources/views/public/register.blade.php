@extends('layouts.app')

@section('title', 'Pendaftaran Kursus Mandiri - KursusKu')

@section('content')
<div class="row justify-content-center g-4">
    <div class="col-lg-3 d-none d-lg-block">
        <div class="persona-art-frame mb-3">
            <span class="persona-tag">Public Form</span>
            <img src="{{ asset('images/persona/contact-character.jpg') }}" alt="Karakter pendaftaran visitor">
        </div>
        <div class="form-glass p-3">
            <h2 class="h6 mb-2">Ketentuan Pendaftaran</h2>
            <ul class="small text-secondary ps-3 mb-0">
                <li class="mb-1">Hanya kursus berstatus <strong>Open</strong> yang dapat didaftarkan.</li>
                <li class="mb-1">Jika email sudah pernah terdaftar, data peserta lama otomatis dipakai tanpa duplikasi.</li>
                <li class="mb-1">Satu peserta tidak dapat mendaftar pada kursus yang sama dua kali.</li>
                <li>Foto bersifat opsional (JPG, JPEG, PNG, WEBP, maks. 2 MB).</li>
            </ul>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="form-glass p-4 p-md-5">
            <span class="badge-accent mb-3">Registrasi Visitor (Tanpa Login)</span>
            <h1 class="h3 mb-2 fw-bold">Form Pendaftaran Course</h1>
            <p class="text-secondary mb-4">
                Silakan pilih kursus yang tersedia dan lengkapi identitas Anda di bawah ini.
            </p>

            <form method="POST" action="{{ route('public.register.store') }}" enctype="multipart/form-data" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="course_id" class="form-label">Course yang Dipilih *</label>
                    <select id="course_id" name="course_id"
                            class="form-select @error('course_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Course (Status Open) --</option>
                        @foreach ($courses as $course)
                            @php
                                $remaining = max(0, $course->quota - $course->enrollments_count);
                            @endphp
                            <option value="{{ $course->id }}"
                                @selected((string) old('course_id', $selectedCourseId) === (string) $course->id)>
                                {{ $course->code }} - {{ $course->name }} (Rp {{ number_format($course->fee, 0, ',', '.') }} | Sisa {{ $remaining }} kursi)
                            </option>
                        @endforeach
                    </select>
                    @error('course_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    @if ($courses->isEmpty())
                        <div class="form-text text-warning">
                            Saat ini belum ada course berstatus open yang dibuka untuk pendaftaran.
                        </div>
                    @endif
                </div>

                <div id="availability" class="alert alert-secondary mb-3">
                    Pilih kursus untuk melihat sisa kursi secara langsung.
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nama Lengkap *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Contoh: Alya Rahma" required>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Alamat Email *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@email.com" required>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label">No. HP (Opsional)</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="Contoh: 081234567890">
                        @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="photo" class="form-label">Foto Participant (JPG/JPEG/PNG/WEBP)</label>
                        <input type="file" id="photo" name="photo"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                               data-photo-preview="#visitor-photo-preview"
                               class="form-control @error('photo') is-invalid @enderror">
                        @error('photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-secondary">Opsional. Maksimal 2 MB. Jika dikosongkan akan memakai default avatar.</div>
                    </div>
                </div>

                <div class="mt-3 d-flex align-items-center gap-3">
                    <img id="visitor-photo-preview"
                         src="{{ asset('images/default-avatar.svg') }}"
                         alt="Preview foto participant"
                         class="participant-avatar-lg">
                    <div class="small text-secondary">
                        <strong>Pratinjau Avatar Participant</strong><br>
                        Tampilan foto saat ini sebelum dikirim.
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button class="btn btn-accent" type="submit">Daftar Sekarang</button>
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-light">Lihat Semua Course</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
