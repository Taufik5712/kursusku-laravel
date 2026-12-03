<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePublicRegistrationRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PublicRegistrationController extends Controller
{
    /**
     * Halaman pendaftaran mandiri untuk Visitor (dapat dibuka tanpa login).
     */
    public function create(Request $request)
    {
        $courses = Course::where('status', 'open')
            ->withCount('enrollments')
            ->orderBy('name')
            ->get();

        $selectedCourseId = $request->query('course_id');

        return view('public.register', compact('courses', 'selectedCourseId'));
    }

    /**
     * Memproses pendaftaran mandiri Visitor ke Course:
     * 1. Validasi server-side (course harus status=open, email valid, foto JPG/JPEG/PNG/WEBP).
     * 2. Cek apakah email Participant sudah ada:
     *    - Jika belum ada -> buat Participant baru.
     *    - Jika sudah ada -> gunakan Participant lama, perbarui nama/HP/foto baru jika diunggah.
     * 3. Cegah duplikasi Enrollment pada Course yang sama untuk Participant tersebut.
     * 4. Cek ketersediaan kuota kursus.
     */
    public function store(StorePublicRegistrationRequest $request)
    {
        $validated = $request->validated();

        $course = Course::withCount('enrollments')->findOrFail($validated['course_id']);

        if ($course->status !== 'open') {
            return back()
                ->withInput()
                ->withErrors(['course_id' => 'Kursus ini tidak berstatus open sehingga pendaftaran ditolak.']);
        }

        if ($course->enrollments_count >= $course->quota) {
            return back()
                ->withInput()
                ->withErrors(['course_id' => 'Maaf, kuota kursi untuk kursus ' . $course->name . ' sudah penuh.']);
        }

        $existingParticipant = Participant::where('email', $validated['email'])->first();

        if ($existingParticipant) {
            $alreadyEnrolled = Enrollment::where('participant_id', $existingParticipant->id)
                ->where('course_id', $course->id)
                ->exists();

            if ($alreadyEnrolled) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'course_id' => 'Email ' . $validated['email'] . ' sudah terdaftar pada kursus ' . $course->name . '. Pendaftaran ganda tidak diperbolehkan.',
                    ]);
            }
        }

        $isNewParticipant = $existingParticipant === null;
        $uploadedPath = null;

        if ($request->hasFile('photo')) {
            $uploadedPath = $request->file('photo')->store('participants', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $course, $existingParticipant, $uploadedPath) {
                if ($existingParticipant) {
                    $oldPhoto = $existingParticipant->photo_path;

                    $existingParticipant->name = $validated['name'];
                    if (! empty($validated['phone'])) {
                        $existingParticipant->phone = $validated['phone'];
                    }
                    if ($uploadedPath) {
                        $existingParticipant->photo_path = $uploadedPath;
                    }
                    $existingParticipant->save();

                    if ($uploadedPath && $oldPhoto && $oldPhoto !== $uploadedPath) {
                        Storage::disk('public')->delete($oldPhoto);
                    }

                    $participant = $existingParticipant;
                } else {
                    $participant = Participant::create([
                        'name'       => $validated['name'],
                        'email'      => $validated['email'],
                        'phone'      => $validated['phone'] ?? null,
                        'photo_path' => $uploadedPath,
                    ]);
                }

                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id'      => $course->id,
                    'status'         => 'registered',
                ]);
            });
        } catch (\Throwable $e) {
            if ($uploadedPath) {
                Storage::disk('public')->delete($uploadedPath);
            }
            throw $e;
        }

        $statusInfo = $isNewParticipant
            ? 'Data participant baru berhasil dibuat'
            : 'Menggunakan data participant yang sudah terdaftar sebelumnya';

        return redirect()
            ->route('public.register.create')
            ->with('success', "Pendaftaran berhasil! {$statusInfo} ({$validated['name']} — {$validated['email']}) untuk kursus {$course->code} - {$course->name}.");
    }
}
