<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title h4 mb-0">Dashboard</h2>
    </x-slot>

    <div class="card border-0 shadow-sm mb-4 dashboard-welcome">
        <div class="card-body p-4">
            <div class="dashboard-welcome-content">
                <h4 class="fw-bold mb-2 dashboard-greeting">
                    Selamat datang, {{ auth()->user()->name }}!
                </h4>

                <p class="text-secondary mb-0">
                    @if(auth()->user()->role === 'admin')
                        Kelola kategori, lapangan, dan reservasi melalui panel administrasi Titik Main.
                    @else
                        Temukan lapangan olahraga dan atur jadwal bermainmu dengan mudah.
                    @endif
                </p>
            </div>
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
        <div class="dashboard-section-heading">
            <h5 class="fw-bold mb-1">Menu Administrasi</h5>
            <p class="text-secondary small mb-0">
                Pilih menu untuk mengelola data aplikasi.
            </p>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 dashboard-menu-card">
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold mb-2">Kategori Olahraga</h5>
                        <p class="text-secondary flex-grow-1">
                            Tambahkan dan kelola kategori olahraga yang tersedia.
                        </p>
                        <a href="{{ route('categories.index') }}"
                            class="btn btn-primary w-100">
                            Kelola Kategori
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 dashboard-menu-card">
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold mb-2">Data Lapangan</h5>
                        <p class="text-secondary flex-grow-1">
                            Atur informasi, fasilitas, harga, dan status lapangan.
                        </p>
                        <a href="{{ route('fields.index') }}"
                            class="btn btn-primary w-100">
                            Kelola Lapangan
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 dashboard-menu-card">
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold mb-2">Reservasi</h5>
                        <p class="text-secondary flex-grow-1">
                            Lihat dan kelola seluruh data pemesanan lapangan.
                        </p>
                        <a href="{{ route('reservations.index') }}"
                            class="btn btn-primary w-100">
                            Kelola Reservasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="dashboard-section-heading">
            <h5 class="fw-bold mb-1">Menu Pengguna</h5>
            <p class="text-secondary small mb-0">
                Mulai aktivitas olahraga melalui menu berikut.
            </p>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 dashboard-menu-card">
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold mb-2">Buat Reservasi</h5>
                        <p class="text-secondary flex-grow-1">
                            Pilih lapangan dan tentukan jadwal bermainmu.
                        </p>
                        <a href="{{ route('reservations.create') }}"
                            class="btn btn-primary w-100">
                            Buat Reservasi
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 dashboard-menu-card">
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold mb-2">Daftar Lapangan</h5>
                        <p class="text-secondary flex-grow-1">
                            Lihat pilihan lapangan, fasilitas, dan harga sewa.
                        </p>
                        <a href="{{ route('fields.index') }}"
                            class="btn btn-primary w-100">
                            Lihat Lapangan
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 dashboard-menu-card">
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold mb-2">Reservasi Saya</h5>
                        <p class="text-secondary flex-grow-1">
                            Periksa status dan riwayat pemesanan lapanganmu.
                        </p>
                        <a href="{{ route('reservations.index') }}"
                            class="btn btn-primary w-100">
                            Lihat Reservasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>
