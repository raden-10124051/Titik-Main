<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="page-title h4 mb-1">Pembayaran Reservasi</h2>
            <p class="text-secondary mb-0">
                Selesaikan pembayaran untuk mengaktifkan reservasi.
            </p>
        </div>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm payment-card">
                <div class="card-body p-4 p-md-5">

                    {{-- COUNTDOWN --}}
                    <div class="text-center mb-4">
                        <h4 class="fw-bold mb-2">Selesaikan Pembayaran</h4>
                        <p class="text-secondary mb-3">
                            Selesaikan pembayaran sebelum waktu habis.
                        </p>

                        <div class="payment-countdown" id="countdown">
                            01:30
                        </div>

                        <small class="text-secondary">
                            Batas waktu pembayaran
                        </small>
                    </div>

                    <hr class="payment-divider">

                    {{-- DETAIL RESERVASI --}}
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">Detail Reservasi</h6>

                        <div class="payment-detail-row">
                            <span>Nama Pemesan</span>
                            <strong>{{ $reservation->customer_name }}</strong>
                        </div>

                        <div class="payment-detail-row">
                            <span>Lapangan</span>
                            <strong>{{ $reservation->field->name }}</strong>
                        </div>

                        <div class="payment-detail-row">
                            <span>Tanggal</span>
                            <strong>
                                {{ $reservation->reservation_date->format('d-m-Y') }}
                            </strong>
                        </div>

                        <div class="payment-detail-row">
                            <span>Waktu</span>
                            <strong>
                                {{ substr($reservation->start_time, 0, 5) }}
                                –
                                {{ substr($reservation->end_time, 0, 5) === '00:00'
                                    ? '24:00'
                                    : substr($reservation->end_time, 0, 5) }}
                            </strong>
                        </div>

                        <div class="payment-detail-row">
                            <span>Metode Pembayaran</span>
                            <strong>
                                {{ $reservation->payment_method === 'qris'
                                    ? 'QRIS'
                                    : 'Virtual Account' }}
                            </strong>
                        </div>
                    </div>

                    {{-- TOTAL PEMBAYARAN --}}
                    <div class="payment-total text-center mb-4">
                        <small>Total Pembayaran</small>
                        <h3 class="fw-bold mb-0">
                            Rp {{ number_format($reservation->total_price, 0, ',', '.') }}
                        </h3>
                    </div>

                    {{-- QRIS --}}
                    @if($reservation->payment_method === 'qris')
                        <div class="payment-method-panel text-center mb-4">
                            <h6 class="fw-bold mb-3">Pembayaran QRIS</h6>

                            <div class="payment-qr-wrapper">
                                <div class="fw-bold mb-3">SIMULASI QRIS</div>

                                <div class="payment-qr">
                                    @foreach(range(1, 81) as $number)
                                        <div class="{{ in_array($number, [1,2,3,4,10,12,19,20,21,28,30,37,38,39,41,43,45,47,49,51,53,55,57,59,61,63,65,67,69,71,73,75,77,79,81]) ? 'qr-dark' : 'qr-light' }}"></div>
                                    @endforeach
                                </div>

                                <small class="text-secondary d-block mt-3">
                                    QRIS simulasi untuk keperluan demonstrasi.
                                </small>
                            </div>
                        </div>

                    {{-- VIRTUAL ACCOUNT --}}
                    @else
                        <div class="payment-method-panel text-center mb-4">
                            <h6 class="fw-bold mb-3">Pembayaran Virtual Account</h6>

                            <div class="payment-va-wrapper">
                                <small class="text-secondary">
                                    Nomor Virtual Account Simulasi
                                </small>

                                <h4 class="fw-bold my-3 payment-va-number">
                                    8808{{ str_pad($reservation->id, 10, '0', STR_PAD_LEFT) }}
                                </h4>

                                <small class="text-secondary">
                                    Nomor ini hanya digunakan untuk simulasi pembayaran.
                                </small>
                            </div>
                        </div>
                    @endif

                    {{-- PESAN KEDALUWARSA --}}
                    <div id="expired-message" class="alert alert-danger d-none">
                        Waktu pembayaran habis. Reservasi akan dibatalkan.
                    </div>

                    {{-- TOMBOL PEMBAYARAN --}}
                    <div class="d-grid gap-2 payment-actions">
                        <form action="{{ route('reservations.payment.success', $reservation) }}"
                            method="POST" id="success-form">
                            @csrf

                            <button type="submit" class="btn btn-primary w-100">
                                Sudah Bayar
                            </button>
                        </form>

                        <form action="{{ route('reservations.payment.failed', $reservation) }}"
                            method="POST" id="failed-form">
                            @csrf

                            <button type="submit" class="btn btn-outline-danger w-100">
                                Gagal Bayar
                            </button>
                        </form>
                    </div>

                    <p class="text-secondary text-center small mt-3 mb-0">
                        Halaman ini merupakan simulasi pembayaran untuk keperluan demonstrasi aplikasi.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const expiresAt = {{ $reservation->payment_expires_at->timestamp * 1000 }};

        const countdown = document.getElementById('countdown');
        const expiredMessage = document.getElementById('expired-message');
        const successForm = document.getElementById('success-form');
        const failedForm = document.getElementById('failed-form');

        let expired = false;

        function updateCountdown() {
            const remaining = Math.max(
                0,
                Math.floor((expiresAt - Date.now()) / 1000)
            );

            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;

            countdown.textContent =
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');

            if (remaining <= 0 && !expired) {
                expired = true;

                countdown.textContent = '00:00';
                expiredMessage.classList.remove('d-none');

                successForm.querySelector('button').disabled = true;
                failedForm.querySelector('button').disabled = true;

                window.setTimeout(() => {
                    failedForm.submit();
                }, 1500);
            }
        }

        updateCountdown();

        const timer = window.setInterval(() => {
            updateCountdown();

            if (expired) {
                window.clearInterval(timer);
            }
        }, 1000);
    </script>
</x-app-layout>
