<x-app-layout>
    <x-slot name="head">
        <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
    </x-slot>

    <x-slot name="header">
        <div class="wadah">
            <h1 class="judul-halaman">Menu Dafélo</h1>
            <p class="keterangan-halaman">Pilih varian untuk melihat harga dan ulasan.</p>
        </div>
    </x-slot>

    <section class="bagian-menu wadah">
        @if ($varians->isEmpty())
            <p class="kosong">Belum ada varian yang tersedia.</p>
        @else
            <div class="grid-varian">
                @foreach ($varians as $variant)
                    @include('variants._kartu', ['variant' => $variant])
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>