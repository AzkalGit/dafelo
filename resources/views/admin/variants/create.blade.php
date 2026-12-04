<x-admin-layout judul="Tambah Varian">
    <div class="baris-judul">
        <h1 class="admin-judul">Tambah Varian</h1>
    </div>

    @include('admin.variants._form', [
        'variant' => null,
        'aksi' => route('admin.varian.store'),
        'tombol' => 'Simpan varian',
    ])
</x-admin-layout>