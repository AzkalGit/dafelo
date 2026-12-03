<x-auth-layout judul="Buat Akun" sub="Daftar gratis untuk memberi rating dan ulasan.">
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="auth-grup">
            <label for="name" class="auth-label">Nama</label>
            <input id="name" class="auth-input {{ $errors->has('name') ? 'auth-input-galat' : '' }}" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')
                <p class="auth-galat">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-grup">
            <label for="email" class="auth-label">Email</label>
            <input id="email" class="auth-input {{ $errors->has('email') ? 'auth-input-galat' : '' }}" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')
                <p class="auth-galat">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-grup">
            <label for="password" class="auth-label">Kata sandi</label>
            <input id="password" class="auth-input {{ $errors->has('password') ? 'auth-input-galat' : '' }}" type="password" name="password" required autocomplete="new-password">
            @error('password')
                <p class="auth-galat">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-grup">
            <label for="password_confirmation" class="auth-label">Ulangi kata sandi</label>
            <input id="password_confirmation" class="auth-input {{ $errors->has('password_confirmation') ? 'auth-input-galat' : '' }}" type="password" name="password_confirmation" required autocomplete="new-password">
            @error('password_confirmation')
                <p class="auth-galat">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-aksi">
            <button type="submit" class="tombol-utama auth-tombol">Daftar</button>
        </div>
    </form>

    <p class="auth-bawah">Sudah punya akun? <a class="auth-tautan" href="{{ route('login') }}">Masuk</a></p>
</x-auth-layout>