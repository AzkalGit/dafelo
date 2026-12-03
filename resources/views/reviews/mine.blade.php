<x-app-layout>
    <x-slot name="head">
        <link rel="stylesheet" href="{{ asset('css/ulasan.css') }}">
    </x-slot>

    <x-slot name="header">
        <div class="wadah">
            <h1 class="detail-judul">Ulasan Saya</h1>
        </div>
    </x-slot>

    <section class="wadah ulasan-saya">
        @if (session('status'))
            <p class="ulasan-notif">{{ session('status') }}</p>
        @endif

        @forelse ($daftar as $item)
            <article class="ulasan-kartu">
                <div class="ulasan-kepala">
                    <strong class="ulasan-nama">{{ $item->variant->name }}</strong>
                    <span class="ulasan-bintang">{{ $item->bintangLabel() }}</span>
                    <span class="ulasan-tanggal">{{ $item->tanggalLabel() }}</span>
                    @if ($item->status === \App\Models\Review::STATUS_DISEMBUNYIKAN)
                        <span class="lencana-sembunyi">Disembunyikan admin</span>
                    @endif
                </div>
                <p class="ulasan-isi">{{ $item->comment }}</p>
                <div class="ulasan-aksi">
                    <a href="{{ route('ulasan.edit', $item) }}" class="tombol-garis">Edit</a>
                    <form method="POST" action="{{ route('ulasan.destroy', $item) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="tombol-garis tombol-hapus">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <p class="kosong">Kamu belum menulis ulasan. <a href="{{ route('varian.index') }}">Lihat Menu</a></p>
        @endforelse
    </section>
</x-app-layout>