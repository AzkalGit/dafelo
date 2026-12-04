@use('App\Models\Review')

<x-admin-layout judul="Moderasi Ulasan">
    <div class="baris-judul">
        <h1 class="admin-judul">Moderasi Ulasan</h1>
    </div>

    <nav class="filter-status" aria-label="Filter status ulasan">
        <a href="{{ route('admin.ulasan.index') }}" class="filter-tautan {{ $filter === null ? 'aktif' : '' }}">Semua</a>
        <a href="{{ route('admin.ulasan.index', ['status' => Review::STATUS_TAMPIL]) }}" class="filter-tautan {{ $filter === Review::STATUS_TAMPIL ? 'aktif' : '' }}">Tampil</a>
        <a href="{{ route('admin.ulasan.index', ['status' => Review::STATUS_DISEMBUNYIKAN]) }}" class="filter-tautan {{ $filter === Review::STATUS_DISEMBUNYIKAN ? 'aktif' : '' }}">Disembunyikan</a>
    </nav>

    <section class="panel-admin">
        @if ($ulasan->isEmpty())
            <p class="kosong">Belum ada ulasan{{ $filter ? ' dengan status ini' : '' }}.</p>
        @else
            <div class="tabel-gulir">
                <table class="tabel-admin tabel-lebar">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Varian</th>
                            <th>Rating</th>
                            <th>Komentar</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ulasan as $butir)
                            <tr>
                                <td>
                                    {{ $butir->user?->name }}
                                    <span class="nama-kecil">{{ $butir->user?->email }}</span>
                                </td>
                                <td>{{ $butir->variant?->name }}</td>
                                <td><span class="bintang-admin" title="{{ $butir->rating }} dari 5">{{ $butir->bintangLabel() }}</span></td>
                                <td class="sel-komentar">{{ $butir->komentarRingkas() }}</td>
                                <td>{{ $butir->tanggalLabel() }}</td>
                                <td>
                                    @if ($butir->status === Review::STATUS_TAMPIL)
                                        <span class="lencana lencana-tampil">Tampil</span>
                                    @else
                                        <span class="lencana lencana-sembunyi">Disembunyikan</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="aksi-baris">
                                        <form method="POST" action="{{ route('admin.ulasan.status', $butir) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="tombol-garis">
                                                {{ $butir->status === Review::STATUS_TAMPIL ? 'Sembunyikan' : 'Tampilkan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.ulasan.destroy', $butir) }}" onsubmit="return confirm('Hapus ulasan ini secara permanen?')">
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

            @if ($ulasan->hasPages())
                <div class="penomoran">{{ $ulasan->links() }}</div>
            @endif
        @endif
    </section>
</x-admin-layout>s