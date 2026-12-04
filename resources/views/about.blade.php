<x-app-layout>
    <x-slot name="head">
        <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
        <link rel="stylesheet" href="{{ asset('css/tentang.css') }}">
    </x-slot>

    <x-slot name="header">
        <div class="wadah">
            <h1 class="tentang-judul">Tentang Dafélo</h1>
        </div>
    </x-slot>

    <section class="tentang-bagian wadah">
        <p class="catatan-contoh">Isi di bawah adalah contoh dan akan diganti dengan data asli kelompok.</p>

        <h2 class="tentang-subjudul">Nilai Produk (contoh)</h2>
        <p class="tentang-teks">Dafélo adalah minuman mango yogurt dengan empat rasa: Original, Green Tea, Coconut, dan Tea, dalam tiga kemasan (P, S, L). Situs ini membantu pelanggan membaca dan menulis ulasan jujur untuk tiap varian.</p>

        <h2 class="tentang-subjudul">Varian dan Kemasan</h2>
        <p class="tentang-teks">Daftar ini diambil langsung dari data situs.</p>
        @if ($varians->isEmpty())
            <p class="kosong">Belum ada varian yang tersedia.</p>
        @else
            <div class="grid-varian">
                @foreach ($varians as $variant)
                    @include('variants._kartu', ['variant' => $variant])
                @endforeach
            </div>
        @endif

        <h2 class="tentang-subjudul">Cara Kerja Ulasan</h2>
        <ol class="langkah-daftar">
            <li class="langkah-butir">Pilih varian di halaman Menu untuk melihat harga dan ulasan pelanggan lain.</li>
            <li class="langkah-butir">Daftar atau masuk ke akun Anda.</li>
            <li class="langkah-butir">Tulis rating 1 sampai 5 dan komentar. Setiap akun hanya bisa mengulas satu kali per varian, dan ulasan boleh diubah atau dihapus kapan saja.</li>
            <li class="langkah-butir">Admin dapat menyembunyikan ulasan yang tidak pantas. Ulasan yang disembunyikan tidak dihitung ke rating varian.</li>
        </ol>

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