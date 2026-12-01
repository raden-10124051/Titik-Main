<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="page-title h4 mb-1">Daftar Lapangan</h2>
            <p class="text-secondary mb-0">Pilih lapangan yang sesuai untuk permainanmu.</p>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($fields->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <h5 class="mb-2">Belum Ada Lapangan</h5>
                <p class="text-secondary mb-0">
                    Saat ini belum ada lapangan yang tersedia.
                </p>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($fields as $field)
                <div class="col-md-6 col-xl-4">
                    <div class="card field-player-card border-0 shadow-sm h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-light text-dark border">
                                    {{ $field->category->name }}
                                </span>

                                @if($field->status === 'available')
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Tersedia</span>
                                @endif
                            </div>

                            <h5 class="fw-semibold mb-2">{{ $field->name }}</h5>

                            <div class="mb-3">
                                <div class="text-secondary small mb-1">Fasilitas</div>
                                <p class="mb-0">
                                    {{ $field->facilities ?: 'Belum ada informasi fasilitas.' }}
                                </p>
                            </div>

                            <div class="mt-auto pt-3 border-top">
                                <div class="text-secondary small">Harga per jam</div>
                                <div class="fs-5 fw-semibold mb-3">
                                    Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}
                                </div>

                                @if($field->status === 'available')
                                    <a href="{{ route('reservations.create', ['field_id' => $field->id]) }}"
                                        class="btn btn-primary w-100">
                                        Buat Reservasi
                                    </a>
                                @else
                                    <button class="btn btn-secondary w-100" disabled>
                                        Tidak Dapat Dipesan
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
