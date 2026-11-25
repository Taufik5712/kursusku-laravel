<div id="course-results" class="form-glass p-0">
    <div class="px-3 py-2 border-bottom border-secondary-subtle d-flex justify-content-between align-items-center flex-wrap gap-2">
        <small class="text-secondary">
            @if ($courses->total() > 0)
                Menampilkan <strong>{{ $courses->firstItem() }}</strong>&ndash;<strong>{{ $courses->lastItem() }}</strong>
                dari <strong>{{ $courses->total() }}</strong> kursus
            @else
                Menampilkan <strong>0</strong> kursus
            @endif
        </small>

        @if (($search ?? '') !== '' || ($status ?? '') !== '')
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @if (($search ?? '') !== '')
                    <span class="badge bg-danger">Kata kunci: "{{ $search }}"</span>
                @endif
                @if (($status ?? '') !== '')
                    <span class="badge bg-light text-dark">Status: {{ ucfirst($status) }}</span>
                @endif
            </div>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-striped mb-0 align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Biaya</th>
                    <th>Kuota</th>
                    <th>Mulai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td><span class="course-code">{{ $course->code }}</span></td>
                        <td>{{ $course->name }}</td>
                        <td>Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                        <td>{{ $course->quota }}</td>
                        <td>{{ $course->start_date->format('d/m/Y') }}</td>
                        <td>
                            @php
                                $statusClass = match($course->status) {
                                    'open' => 'ok',
                                    'draft' => 'low',
                                    default => 'full',
                                };
                            @endphp
                            <span class="seat-pill {{ $statusClass }}">{{ ucfirst($course->status) }}</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('courses.show', $course) }}"
                                   class="btn btn-sm btn-outline-info">
                                    Detail
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                   class="btn btn-sm btn-outline-warning">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('courses.destroy', $course) }}"
                                      onsubmit="return confirm('Hapus kursus ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-secondary">
                            Tidak ada kursus yang sesuai pencarian/filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($courses->hasPages())
        <div class="p-3 border-top border-secondary-subtle d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-secondary">
                Halaman {{ $courses->currentPage() }} dari {{ $courses->lastPage() }}
            </small>
            <div>
                {{ $courses->links() }}
            </div>
        </div>
    @endif
</div>
