<form method="POST" action="{{ $aksi }}" class="form-ulasan">
    @csrf
    @if ($metode !== 'POST')
        @method($metode)
    @endif

    <fieldset class="bintang-pilih">
        <legend class="form-label">Rating</legend>
        @foreach ([1, 2, 3, 4, 5] as $n)
            <label class="bintang-opsi">
                <input type="radio" name="rating" value="{{ $n }}" @checked((int) old('rating', $nilai) === $n) required>
                <span>{{ $n }} &#9733;</span>
            </label>
        @endforeach
    </fieldset>
    @error('rating')
        <p class="galat">{{ $message }}</p>
    @enderror

    <label class="form-label" for="comment">Ulasan</label>
    <textarea id="comment" name="comment" rows="4" maxlength="500" required class="form-isi">{{ old('comment', $komentar) }}</textarea>
    @error('comment')
        <p class="galat">{{ $message }}</p>
    @enderror

    <button type="submit" class="tombol-utama">{{ $tombol }}</button>
</form>