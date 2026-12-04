<x-admin-layout judul="Ubah Varian">
    <div class="baris-judul">
        <h1 class="admin-judul">Ubah Varian: {{ $variant->name }}</h1>
    </div>

    @include('admin.variants._form', [
        'variant' => $variant,
        'aksi' => route('admin.varian.update', $variant),
        'tombol' => 'Simpan perubahan',
    ])
</x-admin-layout>