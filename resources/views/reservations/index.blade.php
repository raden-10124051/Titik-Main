<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="page-title h4 mb-1">Reservasi</h2>
                <p class="text-secondary mb-0">
                    {{ auth()->user()->role === 'admin'
                        ? 'Kelola seluruh reservasi pelanggan.'
                        : 'Lihat dan kelola reservasi Anda.' }}
                </p>
            </div>

            <a href="{{ route('reservations.create') }}" class="btn btn-primary">
                Buat Reservasi
            </a>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->has('payment'))
        <div class="alert alert-danger">
            {{ $errors->first('payment') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm reservation-table-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 reservation-table">
                    <thead>
                        <tr>
                            <th class="ps-4">No.</th>
                            <th>Nama Pemesan</th>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($reservations as $reservation)
                            <tr>
                                <td class="ps-4 text-secondary">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $reservation->customer_name }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $reservation->field->name }}
                                    </div>
                                    <small class="text-secondary">
                                        {{ $reservation->field->category->name }}
                                    </small>
                                </td>

                                <td class="text-nowrap">
                                    {{ $reservation->reservation_date->format('d-m-Y') }}
                                </td>

                                <td class="text-nowrap">
                                    {{ substr($reservation->start_time, 0, 5) }}
                                    –
                                    {{ substr($reservation->end_time, 0, 5) === '00:00'
                                        ? '24:00'
                                        : substr($reservation->end_time, 0, 5) }}
                                </td>

                                <td class="text-nowrap fw-medium">
                                    Rp {{ number_format($reservation->total_price, 0, ',', '.') }}
                                </td>

                                <td class="text-nowrap">
                                    @if($reservation->status === 'pending')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu Pembayaran
                                        </span>
                                    @elseif($reservation->status === 'active')
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @elseif($reservation->status === 'completed')
                                        <span class="badge bg-primary">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Dibatalkan
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center pe-4">
                                    <div class="d-flex justify-content-center align-items-center gap-1">
                                        @if(auth()->user()->role === 'admin')
                                            <a href="{{ route('reservations.edit', $reservation) }}"
                                                class="btn btn-warning btn-sm reservation-action-btn">
                                                Edit
                                            </a>

                                            <form action="{{ route('reservations.destroy', $reservation) }}"
                                                method="POST" class="delete-form">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-danger btn-sm reservation-action-btn">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            @if($reservation->status === 'pending')
                                                <a href="{{ route('reservations.payment', $reservation) }}"
                                                    class="btn btn-primary btn-sm reservation-action-btn">
                                                    Bayar
                                                </a>
                                            @endif

                                            @if(in_array($reservation->status, ['pending', 'active']))
                                                <form action="{{ route('reservations.cancel', $reservation) }}"
                                                    method="POST" class="cancel-form">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="btn btn-outline-danger btn-sm reservation-action-btn">
                                                        Batalkan
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-secondary py-5">
                                    Belum ada reservasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.cancel-form').forEach(form => {
            form.addEventListener('submit', event => {
                if (!confirm('Yakin ingin membatalkan reservasi ini?')) {
                    event.preventDefault();
                }
            });
        });

        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', event => {
                if (!confirm('Yakin ingin menghapus reservasi ini?')) {
                    event.preventDefault();
                }
            });
        });
    </script>
</x-app-layout>
