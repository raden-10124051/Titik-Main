<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="page-title h4 mb-1">Buat Reservasi</h2>
            <p class="text-secondary mb-0">
                Pilih lapangan, tentukan jadwal, dan lengkapi detail pemesanan.
            </p>
        </div>
    </x-slot>

    <form action="{{ route('reservations.store') }}" method="POST">
        @csrf

        <div class="row g-4 reservation-create">

            {{-- INFORMASI LAPANGAN --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100 reservation-panel">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Informasi Lapangan</h5>

                        <div class="mb-4">
                            <label for="field_id" class="form-label fw-semibold">
                                Pilih Lapangan
                            </label>

                            <select name="field_id" id="field_id"
                                class="form-select @error('field_id') is-invalid @enderror"
                                required>
                                <option value="">Pilih lapangan</option>

                                @foreach($fields as $field)
                                    <option value="{{ $field->id }}"
                                        data-category="{{ $field->category->name }}"
                                        data-facilities="{{ $field->facilities ?? 'Belum ada informasi fasilitas' }}"
                                        data-price="{{ $field->price_per_hour }}"
                                        {{ old('field_id', request('field_id')) == $field->id ? 'selected' : '' }}>
                                        {{ $field->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('field_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if($fields->isEmpty())
                                <small class="text-danger">
                                    Belum ada lapangan yang tersedia.
                                </small>
                            @endif
                        </div>

                        {{-- DETAIL LAPANGAN --}}
                        <div class="field-detail-panel border rounded-3 p-3 mb-4">
                            <div class="mb-3">
                                <div class="text-secondary small mb-1">Nama Lapangan</div>
                                <div class="fw-semibold" id="field-name">
                                    Belum dipilih
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="text-secondary small mb-1">Kategori Olahraga</div>
                                <div class="fw-semibold" id="field-category">-</div>
                            </div>

                            <div class="mb-3">
                                <div class="text-secondary small mb-1">Fasilitas</div>
                                <div id="field-facilities">-</div>
                            </div>

                            <div>
                                <div class="text-secondary small mb-1">Harga Sewa</div>
                                <div class="fw-bold fs-5 text-primary" id="field-price">-</div>
                                <small class="text-secondary">Per jam</small>
                            </div>
                        </div>

                        {{-- KETERSEDIAAN JADWAL --}}
                        <div class="mb-3">
                            <h6 class="fw-bold mb-2">Ketersediaan Jadwal</h6>
                            <div id="schedule-loading" class="text-secondary small">
                                Pilih lapangan dan tanggal untuk melihat jadwal.
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-4 small mb-3">
                            <span class="d-flex align-items-center">
                                <span class="schedule-indicator available-indicator"></span>
                                Tersedia
                            </span>

                            <span class="d-flex align-items-center">
                                <span class="schedule-indicator active-indicator"></span>
                                Aktif
                            </span>
                        </div>

                        <div class="schedule-scroll border rounded-3 p-2">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0 schedule-table">
                                    <thead class="sticky-top">
                                        <tr>
                                            <th>Jam</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody id="schedule-list">
                                        <tr>
                                            <td colspan="2" class="text-secondary small text-center py-3">
                                                Jadwal belum ditampilkan.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FORM RESERVASI --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm reservation-panel">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Detail Reservasi</h5>

                        <div class="mb-3">
                            <label for="customer_name" class="form-label fw-semibold">
                                Nama Pemesan
                            </label>

                            <input type="text" name="customer_name" id="customer_name"
                                class="form-control @error('customer_name') is-invalid @enderror"
                                value="{{ old('customer_name', auth()->user()->name) }}"
                                maxlength="150" required>

                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="reservation_date" class="form-label fw-semibold">
                                Tanggal Reservasi
                            </label>

                            <input type="date" name="reservation_date" id="reservation_date"
                                class="form-control @error('reservation_date') is-invalid @enderror"
                                value="{{ old('reservation_date') }}"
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

                                <select name="start_time" id="start_time"
                                    class="form-select @error('start_time') is-invalid @enderror"
                                    required>
                                    <option value="">Pilih jam mulai</option>

                                    @for($hour = 6; $hour < 24; $hour++)
                                        @php($time = sprintf('%02d:00', $hour))

                                        <option value="{{ $time }}"
                                            {{ old('start_time') === $time ? 'selected' : '' }}>
                                            {{ $time }}
                                        </option>
                                    @endfor
                                </select>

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
                                    value="{{ old('end_time') }}" required>

                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- PILIHAN DURASI --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Pilihan Cepat Jam Selesai
                            </label>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="button"
                                    class="btn btn-outline-primary btn-sm duration-button"
                                    data-duration="1">
                                    +1 Jam
                                </button>

                                <button type="button"
                                    class="btn btn-outline-primary btn-sm duration-button"
                                    data-duration="2">
                                    +2 Jam
                                </button>

                                <button type="button"
                                    class="btn btn-outline-primary btn-sm duration-button"
                                    data-duration="3">
                                    +3 Jam
                                </button>
                            </div>

                            <small class="text-secondary d-block mt-2">
                                Durasi dihitung dari jam mulai yang dipilih.
                            </small>
                        </div>

                        {{-- METODE PEMBAYARAN --}}
                        <div class="mb-4">
                            <label for="payment_method" class="form-label fw-semibold">
                                Metode Pembayaran
                            </label>

                            <select name="payment_method" id="payment_method"
                                class="form-select @error('payment_method') is-invalid @enderror"
                                required>
                                <option value="">Pilih metode pembayaran</option>

                                <option value="qris"
                                    {{ old('payment_method') === 'qris' ? 'selected' : '' }}>
                                    QRIS
                                </option>

                                <option value="virtual_account"
                                    {{ old('payment_method') === 'virtual_account' ? 'selected' : '' }}>
                                    Virtual Account
                                </option>
                            </select>

                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @error('payment')
                            <div class="alert alert-danger">
                                {{ $message }}
                            </div>
                        @enderror

                        {{-- TOMBOL AKSI --}}
                        <div class="d-flex flex-wrap justify-content-end gap-2 reservation-form-actions">
                            <a href="{{ route('reservations.index') }}"
                                class="btn btn-outline-secondary">
                                Kembali
                            </a>

                            <button type="submit" class="btn btn-primary"
                                {{ $fields->isEmpty() ? 'disabled' : '' }}>
                                Lanjut Pembayaran
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>

    <script>
        const fieldInput = document.getElementById('field_id');
        const dateInput = document.getElementById('reservation_date');
        const startInput = document.getElementById('start_time');
        const endInput = document.getElementById('end_time');

        const fieldName = document.getElementById('field-name');
        const fieldCategory = document.getElementById('field-category');
        const fieldFacilities = document.getElementById('field-facilities');
        const fieldPrice = document.getElementById('field-price');

        const scheduleLoading = document.getElementById('schedule-loading');
        const scheduleList = document.getElementById('schedule-list');

        function updateFieldDetails() {
            const option = fieldInput.selectedOptions[0];

            if (!option || !option.value) {
                fieldName.textContent = 'Belum dipilih';
                fieldCategory.textContent = '-';
                fieldFacilities.textContent = '-';
                fieldPrice.textContent = '-';
                return;
            }

            fieldName.textContent = option.textContent.trim();
            fieldCategory.textContent = option.dataset.category;
            fieldFacilities.textContent = option.dataset.facilities;

            fieldPrice.textContent = 'Rp ' +
                Number(option.dataset.price).toLocaleString('id-ID');
        }

        function resetStartTimeOptions() {
            Array.from(startInput.options).forEach(option => {
                option.disabled = false;
            });
        }

        function showScheduleMessage(message) {
            scheduleList.innerHTML = '';

            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 2;
            cell.className = 'text-secondary small text-center py-3';
            cell.textContent = message;

            row.appendChild(cell);
            scheduleList.appendChild(row);
        }

        async function loadSchedule() {
            resetStartTimeOptions();
            startInput.value = '';
            endInput.value = '';

            if (!fieldInput.value || !dateInput.value) {
                scheduleLoading.textContent =
                    'Pilih lapangan dan tanggal untuk melihat jadwal.';

                showScheduleMessage('Jadwal belum ditampilkan.');
                return;
            }

            scheduleLoading.textContent = 'Memuat jadwal...';
            showScheduleMessage('Memuat jadwal...');

            try {
                const url = new URL(
                    @json(route('reservations.schedule')),
                    window.location.origin
                );

                url.searchParams.set('field_id', fieldInput.value);
                url.searchParams.set('reservation_date', dateInput.value);

                const response = await fetch(url);

                if (!response.ok) {
                    throw new Error('Gagal memuat jadwal.');
                }

                const slots = await response.json();

                scheduleList.innerHTML = '';

                scheduleLoading.textContent =
                    'Berikut ringkasan ketersediaan jadwal pada tanggal tersebut.';

                if (slots.length === 0) {
                    showScheduleMessage('Tidak ada jadwal yang tersedia.');
                    return;
                }

                slots.forEach(slot => {
                    const row = document.createElement('tr');
                    const timeCell = document.createElement('td');
                    const statusCell = document.createElement('td');

                    timeCell.textContent = `${slot.start} - ${slot.end}`;

                    const isActive = slot.status === 'active';

                    statusCell.textContent = isActive ? 'Aktif' : 'Tersedia';
                    statusCell.className = isActive
                        ? 'text-danger fw-semibold'
                        : 'text-success fw-semibold';

                    row.appendChild(timeCell);
                    row.appendChild(statusCell);
                    scheduleList.appendChild(row);

                    const option = startInput.querySelector(
                        `option[value="${slot.start}"]`
                    );

                    if (option) {
                        option.disabled = isActive;
                    }
                });

            } catch (error) {
                scheduleLoading.textContent =
                    'Jadwal gagal dimuat. Coba pilih ulang lapangan atau tanggal.';

                showScheduleMessage('Gagal memuat jadwal.');
            }
        }

        fieldInput.addEventListener('change', () => {
            updateFieldDetails();
            loadSchedule();
        });

        dateInput.addEventListener('change', loadSchedule);

        document.querySelectorAll('[data-duration]').forEach(button => {
            button.addEventListener('click', () => {
                if (!startInput.value) {
                    alert('Pilih jam mulai terlebih dahulu.');
                    return;
                }

                const [hour] = startInput.value.split(':').map(Number);
                const totalMinutes =
                    hour * 60 + Number(button.dataset.duration) * 60;

                if (totalMinutes > 1440) {
                    alert('Jam selesai melewati batas operasional pukul 24.00.');
                    return;
                }

                const endHour = Math.floor(totalMinutes / 60);

                endInput.value = totalMinutes === 1440
                    ? '00:00'
                    : String(endHour).padStart(2, '0') + ':00';
            });
        });

        updateFieldDetails();

        if (fieldInput.value && dateInput.value) {
            loadSchedule();
        }
    </script>
</x-app-layout>
