<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title h4 mb-0">Dashboard</h2>
    </x-slot>

    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-2">Selamat datang, {{ auth()->user()->name }}!</h4>
                    <p class="text-secondary mb-0">
                        Selamat datang di Titik Main, platform pengelolaan dan reservasi lapangan olahraga.
                    </p>
                </div>
            </div>
        </div>

        @if(auth()->user()->role === 'admin')
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold">Kelola Kategori</h5>
                        <p class="text-secondary">Tambahkan, ubah, dan hapus kategori olahraga.</p>
                        <a href="{{ route('categories.index') }}" class="btn btn-primary">
                            Kelola Kategori
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold">Panel Admin</h5>
                        <p class="text-secondary">Anda masuk sebagai administrator Titik Main.</p>
                        <span class="badge bg-success">Administrator</span>
                    </div>
                </div>
            </div>
        @else
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold">Reservasi Lapangan</h5>
                        <p class="text-secondary">Temukan lapangan olahraga dan lakukan reservasi.</p>
                        <span class="badge bg-primary">Pengguna</span>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
