<x-guest-layout>
    <div class="auth-heading">
        <h2>Selamat Datang</h2>
        <p>Masuk ke akun Titik Main untuk melanjutkan.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-3">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mb-4">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-gray-300 shadow-sm"
                    name="remember"
                >
                <span class="ms-2 text-sm text-secondary">Ingat saya</span>
            </label>
        </div>

        <div class="d-grid">
            <x-primary-button class="w-100 justify-content-center">
                Masuk
            </x-primary-button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="auth-footer">
            <span>Belum memiliki akun?</span>
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
    @endif
</x-guest-layout>
