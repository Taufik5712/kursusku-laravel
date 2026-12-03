@extends('layouts.app')

@section('title', 'Tambah Enrollment (Staff) - KursusKu')

@section('content')
<div class="row justify-content-center g-4">
    <div class="col-lg-3 d-none d-lg-block">
        <div class="persona-art-frame">
            <span class="persona-tag">Staff</span>
            <img src="{{ asset('images/persona/contact-character.jpg') }}" alt="Karakter pendaftaran">
        </div>
    </div>
    <div class="col-lg-8">
        <div class="form-glass p-4 p-md-5">
            <span class="badge-accent mb-2">Staff Enrollment</span>
            <h1 class="h3 mb-2 mt-2 fw-bold">Tambah Enrollment</h1>
            <p class="text-secondary mb-4">
                Pilih participant dan kursus berstatus open yang akan didaftarkan. Satu participant hanya boleh terdaftar sekali pada kursus yang sama.
            </p>

            <form method="POST" action="{{ route('enrollments.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="participant_id" class="form-label">Participant</label>
                    <select id="participant_id" name="participant_id"
                            class="form-select @error('participant_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Participant --</option>
                        @foreach ($participants as $participant)
                            <option value="{{ $participant->id }}"
                                @selected(old('participant_id') == $participant->id)>
                                {{ $participant->name }} - {{ $participant->email }}
                            </option>
                        @endforeach
                    </select>
                    @error('participant_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="course_id" class="form-label">Pilih Kursus</label>
                    <select id="course_id" name="course_id"
                            class="form-select @error('course_id') is-invalid @enderror" required>
                        <option value="">-- pilih kursus --</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                                {{ $course->code }} - {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('course_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div id="availability" class="alert alert-secondary">
                    Pilih kursus untuk melihat sisa kursi.
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-accent" type="submit">Simpan Enrollment</button>
                    <a href="{{ route('enrollments.index') }}" class="btn btn-outline-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
