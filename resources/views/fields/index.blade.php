<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="page-title h4 mb-1">Data Lapangan</h2>
                <p class="text-secondary mb-0">Kelola daftar lapangan olahraga.</p>
            </div>

            <a href="{{ route('fields.create') }}" class="btn btn-primary">
                Tambah Lapangan
            </a>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm field-stat-card">
                <div class="card-body">
                    <div class="text-secondary small">Total Lapangan</div>
                    <div class="fs-4 fw-semibold">{{ $fields->count() }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm field-stat-card">
                <div class="card-body">
                    <div class="text-secondary small">Tersedia</div>
                    <div class="fs-4 fw-semibold text-success">
                        {{ $fields->where('status', 'available')->count() }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm field-stat-card">
                <div class="card-body">
                    <div class="text-secondary small">Tidak Tersedia</div>
                    <div class="fs-4 fw-semibold text-secondary">
                        {{ $fields->where('status', 'unavailable')->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 fields-table">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" width="60">No.</th>
                            <th>Nama Lapangan</th>
                            <th>Kategori</th>
                            <th>Fasilitas</th>
                            <th>Harga/Jam</th>
                            <th>Status</th>
                            <th class="text-center" width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($fields as $field)
                            <tr>
                                <td class="ps-4">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $field->name }}</td>
                                <td>{{ $field->category->name }}</td>
                                <td>{{ $field->facilities ?: '-' }}</td>
                                <td>
                                    Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($field->status === 'available')
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Tersedia</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('fields.edit', $field) }}"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('fields.destroy', $field) }}"
                                        method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-4">
                                    Belum ada data lapangan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', event => {
                if (!confirm('Yakin ingin menghapus lapangan ini?')) {
                    event.preventDefault();
                }
            });
        });
    </script>
</x-app-layout>
