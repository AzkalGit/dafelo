<x-app-layout>
    <x-slot name="head">
        <link rel="stylesheet" href="{{ asset('css/ulasan.css') }}">
    </x-slot>

    <x-slot name="header">
        <div class="wadah">
            <a href="{{ route('ulasan.mine') }}" class="detail-kembali">&larr; Kembali ke Ulasan Saya</a>
            <h1 class="detail-judul">Edit ulasan: {{ $review->variant->name }}</h1>
        </div>
    </x-slot>

    <section class="wadah form-ulasan-kotak">
        @include('reviews._form', [
            'aksi' => route('ulasan.update', $review),
            'metode' => 'PATCH',
            'nilai' => $review->rating,
            'komentar' => $review->comment,
            'tombol' => 'Simpan perubahan',
        ])
    </section>
</x-app-layout>