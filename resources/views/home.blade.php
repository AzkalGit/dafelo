<x-app-layout>
    <x-slot name="head">
        <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
        <link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
    </x-slot>

    @php
        $varianHero = $unggulan->first();
    @endphp

    <section class="hero">
        <div class="hero-isi wadah">
            <div class="hero-kiri">
                <p class="hero-kecil">Selamat datang</p>
                <h1 class="hero-judul">Dafélo</h1>
                <p class="hero-teks">Baca dan tulis ulasan untuk setiap varian Dafélo.</p>
                <div class="hero-aksi">
                    <a href="{{ route('varian.index') }}" class="tombol-kuning">Lihat Menu</a>
                    @guest
                        <a href="{{ route('register') }}" class="tombol-terang">Daftar untuk Menulis Ulasan</a>
                    @endguest
                </div>
            </div>
            @if ($varianHero)
                <div class="hero-visual">
                    <div class="hero-bingkai">
                        @if ($varianHero->imageUrl())
                            <img src="{{ $varianHero->imageUrl() }}" alt="{{ $varianHero->name }}" class="hero-gambar">
                        @else
                            <div class="hero-kosong">{{ mb_substr($varianHero->name, 0, 1) }}</div>
                        @endif
                        <div class="hero-keterangan">
                            <span class="hero-nama">{{ $varianHero->name }}</span>
                            <span class="hero-rating">
                                @if ($varianHero->reviews_count > 0)&#9733; @endif{{ $varianHero->ratingLabel() }}
                            </span>
                        </div>
                    </div>

                    @if ($ulasanHero)
                        <div class="hero-ulasan">
                            <p class="hero-ulasan-bintang">{{ str_repeat('★', (int) $ulasanHero->rating) }}</p>
                            <p class="hero-ulasan-teks">&ldquo;{{ $ulasanHero->komentarRingkas(90) }}&rdquo;</p>
                            <p class="hero-ulasan-nama">{{ $ulasanHero->user->name }} &middot; {{ $ulasanHero->variant->name }}</p>
                        </div>
                    @endif

                    @if ($rataRata)
                        <div class="hero-statistik">
                            <span class="hero-statistik-angka">{{ $rataRata }} / 5</span>
                            <span class="hero-statistik-label">dari {{ $jumlahUlasan }} ulasan pelanggan</span>
                        </div>
                    @endif
                </div>
            @endif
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