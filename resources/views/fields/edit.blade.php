<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="page-title h4 mb-1">Edit Lapangan</h2>
            <p class="text-secondary mb-0">Perbarui informasi lapangan olahraga.</p>
        </div>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 category-form">
                    <form action="{{ route('fields.update', $field) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="category_id" class="form-label fw-semibold">
                                Kategori Olahraga
                            </label>
                            <select name="category_id" id="category_id"
                                class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">Pilih kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $field->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Nama Lapangan
                            </label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $field->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="facilities" class="form-label fw-semibold">
                                Fasilitas
                            </label>
                            <textarea name="facilities" id="facilities" rows="4"
                                class="form-control @error('facilities') is-invalid @enderror"
                                placeholder="Contoh: Ruang ganti, toilet, tempat parkir, dan tribun">{{ old('facilities', $field->facilities) }}</textarea>
                            @error('facilities')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price_per_hour" class="form-label fw-semibold">
                                Harga per Jam (Rp)
                            </label>
                            <input type="number" name="price_per_hour" id="price_per_hour"
                                class="form-control @error('price_per_hour') is-invalid @enderror"
                                value="{{ old('price_per_hour', $field->price_per_hour) }}"
                                min="0" step="1000" required>
                            @error('price_per_hour')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">
                                Status Lapangan
                            </label>
                            <select name="status" id="status"
                                class="form-select @error('status') is-invalid @enderror" required>
                                <option value="available"
                                    {{ old('status', $field->status) === 'available' ? 'selected' : '' }}>
                                    Tersedia
                                </option>
                                <option value="unavailable"
                                    {{ old('status', $field->status) === 'unavailable' ? 'selected' : '' }}>
                                    Tidak Tersedia
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2 category-form-actions">
                            <a href="{{ route('fields.index') }}" class="btn btn-outline-secondary">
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
