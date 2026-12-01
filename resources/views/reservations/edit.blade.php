<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title h4 mb-0">Edit Reservasi</h2>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm reservation-panel">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h5 class="fw-bold mb-1">Informasi Reservasi</h5>
                        <p class="text-secondary small mb-0">
                            Perbarui data dan status reservasi melalui formulir berikut.
                        </p>
                    </div>

                    <form action="{{ route('reservations.update', $reservation) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="customer_name" class="form-label fw-semibold">
                                Nama Pemesan
                            </label>
                            <input type="text" name="customer_name" id="customer_name"
                                class="form-control @error('customer_name') is-invalid @enderror"
                                value="{{ old('customer_name', $reservation->customer_name) }}"
                                maxlength="150" required>
                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="field_id" class="form-label fw-semibold">
                                Pilih Lapangan
                            </label>
                            <select name="field_id" id="field_id"
                                class="form-select @error('field_id') is-invalid @enderror" required>
                                @foreach($fields as $field)
                                    <option value="{{ $field->id }}"
                                        {{ old('field_id', $reservation->field_id) == $field->id ? 'selected' : '' }}>
                                        {{ $field->name }} - {{ $field->category->name }}
                                        (Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}/jam)
                                    </option>
                                @endforeach
                            </select>
                            @error('field_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="reservation_date" class="form-label fw-semibold">
                                Tanggal Reservasi
                            </label>
                            <input type="date" name="reservation_date" id="reservation_date"
                                class="form-control @error('reservation_date') is-invalid @enderror"
                                value="{{ old('reservation_date', $reservation->reservation_date->format('Y-m-d')) }}"
                                min="{{ date('Y-m-d') }}" required>
                            @error('reservation_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_time" class="form-label fw-semibold">
                                    Jam Mulai
                                </label>
                                <input type="time" name="start_time" id="start_time"
                                    class="form-control @error('start_time') is-invalid @enderror"
                                    value="{{ old('start_time', substr($reservation->start_time, 0, 5)) }}"
                                    min="06:00" max="23:00" step="3600" required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="end_time" class="form-label fw-semibold">
                                    Jam Selesai
                                </label>
                                <input type="time" name="end_time" id="end_time"
                                    class="form-control @error('end_time') is-invalid @enderror"
                                    value="{{ old('end_time', substr($reservation->end_time, 0, 5)) }}"
                                    step="3600" required>
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-secondary">
                                    Untuk reservasi sampai tengah malam, pilih 00:00.
                                </small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">
                                Status Reservasi
                            </label>
                            <select name="status" id="status"
                                class="form-select @error('status') is-invalid @enderror" required>
                                <option value="pending"
                                    {{ old('status', $reservation->status) === 'pending' ? 'selected' : '' }}>
                                    Menunggu Pembayaran
                                </option>
                                <option value="active"
                                    {{ old('status', $reservation->status) === 'active' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="cancelled"
                                    {{ old('status', $reservation->status) === 'cancelled' ? 'selected' : '' }}>
                                    Dibatalkan
                                </option>
                                <option value="completed"
                                    {{ old('status', $reservation->status) === 'completed' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="reservation-form-actions d-flex justify-content-end flex-wrap gap-2">
                            <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary">
                                Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>