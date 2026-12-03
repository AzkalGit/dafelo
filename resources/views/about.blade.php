<x-app-layout>
    <x-slot name="head">
        <link rel="stylesheet" href="{{ asset('css/tentang.css') }}">
    </x-slot>

    <x-slot name="header">
        <div class="wadah">
            <h1 class="tentang-judul">Tentang Dafélo</h1>
        </div>
    </x-slot>

    <section class="tentang-bagian wadah">
        <p class="tentang-catatan">Isi di bawah adalah contoh dan akan diganti dengan data asli kelompok.</p>

        <h2 class="tentang-subjudul">Nilai Produk (contoh)</h2>
        <p class="tentang-teks">Dafélo menghadirkan minuman dengan empat varian: Original, Coconut, Green Tea, dan Tea, dalam tiga ukuran (S, M, L). Situs ini membantu pelanggan membaca dan menulis ulasan jujur untuk tiap varian.</p>

        <h2 class="tentang-subjudul">Analisis SWOT (contoh)</h2>
        <div class="swot-grid">
            <div class="swot-kotak">
                <h3 class="swot-judul">Kekuatan</h3>
                <p class="swot-teks">Pilihan varian beragam dan harga terjangkau (contoh).</p>
            </div>
            <div class="swot-kotak">
                <h3 class="swot-judul">Kelemahan</h3>
                <p class="swot-teks">Merek baru dan belum dikenal luas (contoh).</p>
            </div>
            <div class="swot-kotak">
                <h3 class="swot-judul">Peluang</h3>
                <p class="swot-teks">Tren minuman kekinian di kalangan mahasiswa (contoh).</p>
            </div>
            <div class="swot-kotak">
                <h3 class="swot-judul">Ancaman</h3>
                <p class="swot-teks">Banyak pesaing dengan produk serupa (contoh).</p>
            </div>
        </div>
    </section>
</x-app-layout>