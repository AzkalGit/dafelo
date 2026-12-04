<x-app-layout>
    <x-slot name="head">
        <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
        <link rel="stylesheet" href="{{ asset('css/ulasan.css') }}">
    </x-slot>

    <x-slot name="header">
        <div class="wadah">
            <a href="{{ route('varian.index') }}" class="detail-kembali">&larr; Kembali ke Menu</a>
            <h1 class="detail-judul">{{ $variant->name }}</h1>
        </div>
    </x-slot>

    @php
        $gambarKemasan = collect(array_keys(\App\Models\Variant::KEMASAN))
            ->mapWithKeys(fn ($kode) => [$kode => $variant->imageUrl($kode) ?? $variant->imageUrl()]);
    @endphp

    <section class="detail-atas wadah" x-data="{ kemasan: 'L' }">
        <div class="detail-galeri">
            @foreach ($gambarKemasan as $kode => $url)
                @if ($url)
                    <img x-show="kemasan === '{{ $kode }}'" x-cloak src="{{ $url }}" alt="{{ $variant->name }} kemasan {{ $kode }}" class="detail-gambar">
                @endif
            @endforeach

            @if ($gambarKemasan->filter()->isEmpty())
                <div class="detail-gambar detail-gambar-kosong">{{ mb_substr($variant->name, 0, 1) }}</div>
            @endif
        </div>

        <div class="detail-info">
            <p class="detail-rating">
                @if ($ulasan->count() > 0)&#9733; @endif{{ $variant->ratingLabel() }}
            </p>
            <p class="detail-deskripsi">{{ $variant->description ?: 'Deskripsi belum tersedia.' }}</p>

            <p class="harga-petunjuk">Pilih kemasan:</p>
            <div class="harga-daftar" role="group" aria-label="Pilih kemasan">
                @foreach (array_keys(\App\Models\Variant::KEMASAN) as $kode)
                    <button type="button" class="harga-butir"
                            :class="{ 'harga-butir-aktif': kemasan === '{{ $kode }}' }"
                            :aria-pressed="(kemasan === '{{ $kode }}').toString()"
                            @click="kemasan = '{{ $kode }}'">
                        <span class="harga-ukuran">{{ $kode }}</span>
                        <span class="harga-nilai">{{ $variant->hargaKemasan($kode) }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ulasan-bagian wadah">
        <h2 class="ulasan-judul">Ulasan ({{ $ulasan->count() }})</h2>

        @if (session('status'))
            <p class="ulasan-notif">{{ session('status') }}</p>
        @endif

        @guest
            <p class="ulasan-ajakan">
                <a href="{{ route('login') }}">Masuk untuk menulis ulasan</a>
            </p>
        @endguest

        @auth
            @if ($bisaMenulis)
                <div class="form-ulasan-kotak">
                    <h3 class="form-judul">Tulis ulasanmu</h3>
                    @include('reviews._form', [
                        'aksi' => route('ulasan.store', $variant),
                        'metode' => 'POST',
                        'nilai' => 0,
                        'komentar' => '',
                        'tombol' => 'Kirim ulasan',
                    ])
                </div>
            @elseif ($ulasanSaya)
                <p class="ulasan-ajakan">
                    Kamu sudah mengulas varian ini. <a href="{{ route('ulasan.mine') }}">Lihat Ulasan Saya</a>
                </p>
            @endif
        @endauth

        @forelse ($ulasan as $item)
            <article class="ulasan-kartu">
                <div class="ulasan-kepala">
                    <strong class="ulasan-nama">{{ $item->user->name }}</strong>
                    <span class="ulasan-bintang">{{ $item->bintangLabel() }}</span>
                    <span class="ulasan-tanggal">{{ $item->tanggalLabel() }}</span>
                </div>
                <p class="ulasan-isi">{{ $item->comment }}</p>
            </article>
        @empty
            <p class="kosong">Belum ada ulasan untuk varian ini.</p>
        @endforelse
    </section>
</x-app-layout>