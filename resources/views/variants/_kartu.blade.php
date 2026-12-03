<a href="{{ route('varian.show', $variant) }}" class="kartu-varian">
    @if ($variant->imageUrl())
        <img src="{{ $variant->imageUrl() }}" alt="{{ $variant->name }}" class="kartu-gambar">
    @else
        <div class="kartu-gambar kartu-gambar-kosong">{{ mb_substr($variant->name, 0, 1) }}</div>
    @endif
    <div class="kartu-isi">
        <h3 class="kartu-nama">{{ $variant->name }}</h3>
        <p class="kartu-rating">
            @if ($variant->reviews_count > 0)&#9733; @endif{{ $variant->ratingLabel() }}
        </p>
        <p class="kartu-harga">Ukuran S: {{ $variant->hargaLabel('s') }}</p>
    </div>
</a>