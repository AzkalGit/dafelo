<x-app-layout>
    <x-slot name="head">
        <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
        <link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
    </x-slot>

    <section class="hero">
        <div class="hero-isi wadah">
            <p class="hero-kecil">Selamat datang</p>
            <h1 class="hero-judul">Dafélo</h1>
            <p class="hero-teks">Baca dan tulis ulasan untuk setiap varian Dafélo.</p>
            <div class="hero-aksi">
                <a href="{{ route('varian.index') }}" class="tombol-utama">Lihat Menu</a>
                @guest
                    <a href="{{ route('register') }}" class="tombol-garis tombol-tautan">Daftar untuk Menulis Ulasan</a>
                @endguest
            </div>
        </div>
    </section>

    <section class="bagian-unggulan wadah">
        <h2 class="bagian-judul">Varian Unggulan</h2>
        <p class="bagian-keterangan">Varian dengan rating tertinggi dari ulasan pelanggan.</p>

        @if ($unggulan->isEmpty())
            <p class="kosong">Belum ada varian yang ditampilkan.</p>
        @else
            <div class="grid-varian">
                @foreach ($unggulan as $variant)
                    @include('variants._kartu', ['variant' => $variant])
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>