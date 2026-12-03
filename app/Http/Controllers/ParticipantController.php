<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreParticipantRequest;
use App\Http\Requests\UpdateParticipantRequest;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $participants = Participant::query()
            ->withCount('enrollments')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact('participants', 'search'));
    }

    public function create()
    {
        return view('participants.create');
    }

    public function store(StoreParticipantRequest $request)
    {
        $validated = $request->validated();
        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('participants', 'public');
        }

        Participant::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'photo_path' => $photoPath,
        ]);

        return to_route('participants.index')
            ->with('success', 'Data participant berhasil ditambahkan.');
    }

    public function show(Participant $participant)
    {
        $participant->load(['enrollments.course']);

        return view('participants.show', compact('participant'));
    }

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    public function update(UpdateParticipantRequest $request, Participant $participant)
    {
        $validated = $request->validated();

        $participant->name = $validated['name'];
        $participant->email = $validated['email'];
        $participant->phone = $validated['phone'] ?? null;

        if ($request->boolean('remove_photo') && ! $request->hasFile('photo')) {
            if ($participant->photo_path) {
                Storage::disk('public')->delete($participant->photo_path);
                $participant->photo_path = null;
            }
        }

        if ($request->hasFile('photo')) {
            $oldPhoto = $participant->photo_path;
            $participant->photo_path = $request->file('photo')->store('participants', 'public');

            if ($oldPhoto && $oldPhoto !== $participant->photo_path) {
                Storage::disk('public')->delete($oldPhoto);
            }
        }

        $participant->save();

        return to_route('participants.show', $participant)
            ->with('success', 'Data participant berhasil diperbarui.');
    }

    /**
     * Menghapus participant — route ini dilindungi middleware role:admin.
     */
    public function destroy(Participant $participant)
    {
        if ($participant->photo_path) {
            Storage::disk('public')->delete($participant->photo_path);
        }

        $participant->delete();

        return to_route('participants.index')
            ->with('success', 'Data participant berhasil dihapus.');
    }
}
