<x-admin-layout judul="Varian">
    <div class="baris-judul">
        <h1 class="admin-judul">Kelola Varian</h1>
        <a href="{{ route('admin.varian.create') }}" class="tombol-utama">Tambah varian</a>
    </div>

    <section class="panel-admin">
        @if ($varians->isEmpty())
            <p class="kosong">Belum ada varian.</p>
        @else
            <div class="tabel-gulir">
                <table class="tabel-admin">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Harga</th>
                            <th>Rating</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($varians as $varian)
                            <tr>
                                <td>
                                    @if ($varian->imageUrl())
                                        <img src="{{ $varian->imageUrl() }}" alt="Gambar {{ $varian->name }}" class="gambar-mini">
                                    @else
                                        <span class="gambar-kosong" aria-hidden="true">–</span>
                                    @endif
                                </td>
                                <td>{{ $varian->name }}</td>
                                <td>
                                    @if ($varian->status === \App\Models\Variant::STATUS_AKTIF)
                                        <span class="lencana lencana-aktif">Aktif</span>
                                    @else
                                        <span class="lencana lencana-nonaktif">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <ul class="daftar-harga">
                                        <li>S: {{ $varian->hargaLabel('s') }}</li>
                                        <li>M: {{ $varian->hargaLabel('m') }}</li>
                                        <li>L: {{ $varian->hargaLabel('l') }}</li>
                                    </ul>
                                </td>
                                <td>
                                    {{ $varian->ratingLabel() }}
                                    @if ($varian->reviews_count > 0)
                                        <small>({{ $varian->reviews_count }} ulasan)</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="aksi-baris">
                                        <a href="{{ route('admin.varian.edit', $varian) }}" class="tombol-garis">Ubah</a>
                                        <form method="POST" action="{{ route('admin.varian.destroy', $varian) }}" onsubmit="return confirm('Hapus varian {{ $varian->name }} beserta semua ulasannya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tombol-bahaya">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-admin-layout>