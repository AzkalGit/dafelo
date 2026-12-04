<x-admin-layout judul="Dashboard">
    <div class="baris-judul">
        <h1 class="admin-judul">Dashboard</h1>
    </div>

    <div class="kartu-grid">
        @foreach ($kartu as [$label, $nilai, $catatan])
            <div class="kartu-statistik">
                <p class="kartu-label">{{ $label }}</p>
                <p class="kartu-nilai">{{ $nilai }}</p>
                <p class="kartu-catatan">{{ $catatan }}</p>
            </div>
        @endforeach
    </div>

    <section class="panel-admin">
        <h2 class="panel-judul">Ulasan terbaru</h2>

        @if ($ulasanTerbaru->isEmpty())
            <p class="kosong">Belum ada ulasan.</p>
        @else
            <div class="tabel-gulir">
                <table class="tabel-admin">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Varian</th>
                            <th>Rating</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ulasanTerbaru as $ulasan)
                            <tr>
                                <td>{{ $ulasan->user->name }}</td>
                                <td>{{ $ulasan->variant->name }}</td>
                                <td>{{ $ulasan->bintangLabel() }}</td>
                                <td>{{ $ulasan->tanggalLabel() }}</td>
                                <td>
                                    @if ($ulasan->status === \App\Models\Review::STATUS_TAMPIL)
                                        <span class="lencana lencana-tampil">Tampil</span>
                                    @else
                                        <span class="lencana lencana-sembunyi">Disembunyikan</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-admin-layout>