<form method="POST" action="{{ $aksi }}" enctype="multipart/form-data" class="formulir-admin">
    @csrf
    @if ($variant)
        @method('PATCH')
    @endif

    <div class="kolom">
        <label for="name" class="kolom-label">Nama varian</label>
        <input type="text" id="name" name="name" value="{{ old('name', $variant?->name) }}" class="kolom-input" maxlength="100" required>
        @error('name')
            <p class="galat">{{ $message }}</p>
        @enderror
        @error('slug')
            <p class="galat">{{ $message }}</p>
        @enderror
    </div>

    <div class="kolom">
        <label for="description" class="kolom-label">Deskripsi</label>
        <textarea id="description" name="description" rows="5" class="kolom-input" maxlength="2000" required>{{ old('description', $variant?->description) }}</textarea>
        @error('description')
            <p class="galat">{{ $message }}</p>
        @enderror
    </div>

    <div class="kolom-harga">
        @foreach (['s' => 'Harga S', 'm' => 'Harga M', 'l' => 'Harga L'] as $ukuran => $label)
            <div class="kolom">
                <label for="price_{{ $ukuran }}" class="kolom-label">{{ $label }} (Rp)</label>
                <input type="number" id="price_{{ $ukuran }}" name="price_{{ $ukuran }}" value="{{ old('price_'.$ukuran, $variant?->{'price_'.$ukuran}) }}" class="kolom-input" min="0" step="1" inputmode="numeric">
                @error('price_'.$ukuran)
                    <p class="galat">{{ $message }}</p>
                @enderror
            </div>
        @endforeach
    </div>
    <p class="kolom-bantu">Kosongkan harga bila belum ada; di situs akan tampil "Belum tersedia".</p>

    <div class="kolom">
        <label for="status" class="kolom-label">Status</label>
        <select id="status" name="status" class="kolom-input">
            @foreach ([\App\Models\Variant::STATUS_AKTIF => 'Aktif', \App\Models\Variant::STATUS_NONAKTIF => 'Nonaktif'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('status', $variant?->status ?? \App\Models\Variant::STATUS_AKTIF) === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="kolom-bantu">Varian nonaktif tidak tampil di situs, tetapi ulasannya tetap tersimpan.</p>
        @error('status')
            <p class="galat">{{ $message }}</p>
        @enderror
    </div>

    <div class="kolom">
        <label for="image" class="kolom-label">Gambar (JPG, PNG, atau WebP, maks. 2 MB)</label>
        @if ($variant?->imageUrl())
            <img src="{{ $variant->imageUrl() }}" alt="Gambar {{ $variant->name }}" class="gambar-pratinjau">
            <p class="kolom-bantu">Pilih berkas baru hanya bila ingin mengganti gambar.</p>
        @endif
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="kolom-input">
        @error('image')
            <p class="galat">{{ $message }}</p>
        @enderror
    </div>

    <div class="aksi-formulir">
        <button type="submit" class="tombol-utama">{{ $tombol }}</button>
        <a href="{{ route('admin.varian.index') }}" class="tombol-garis">Batal</a>
    </div>
</form>