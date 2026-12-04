<x-app-layout>
    <x-slot name="head">
        <link rel="stylesheet" href="{{ asset('css/kontak.css') }}">
    </x-slot>

    <x-slot name="header">
        <div class="wadah">
            <h1 class="kontak-judul">Kontak</h1>
        </div>
    </x-slot>

    <section class="kontak-bagian wadah">
        <p class="catatan-contoh">Data kontak asli belum diisi.</p>

        <div class="kontak-daftar">
            <div class="kontak-butir">
                <span class="kontak-label">Alamat</span>
                <span class="kontak-nilai">Belum tersedia</span>
            </div>
            <div class="kontak-butir">
                <span class="kontak-label">Instagram</span>
                <span class="kontak-nilai">Belum tersedia</span>
            </div>
            <div class="kontak-butir">
                <span class="kontak-label">WhatsApp</span>
                <span class="kontak-nilai">Belum tersedia</span>
            </div>
        </div>
    </section>
</x-app-layout>