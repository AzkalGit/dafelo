<x-auth-layout judul="Masuk" sub="Masuk untuk menulis ulasan varian Dafélo.">
    @if (session('status'))
        <div class="auth-notif">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="auth-grup">
            <label for="email" class="auth-label">Email</label>
            <input id="email" class="auth-input {{ $errors->has('email') ? 'auth-input-galat' : '' }}" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <p class="auth-galat">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-grup">
            <label for="password" class="auth-label">Kata sandi</label>
            <input id="password" class="auth-input {{ $errors->has('password') ? 'auth-input-galat' : '' }}" type="password" name="password" required autocomplete="current-password">
            @error('password')
                <p class="auth-galat">{{ $message }}</p>
            @enderror
        </div>

        <label for="remember_me" class="auth-ingat">
            <input id="remember_me" type="checkbox" name="remember">
            <span>Ingat saya</span>
        </label>

        <div class="auth-aksi">
            <button type="submit" class="tombol-utama auth-tombol">Masuk</button>
            @if (Route::has('password.request'))
                <a class="auth-tautan" href="{{ route('password.request') }}">Lupa kata sandi?</a>
            @endif
        </div>
    </form>

    <p class="auth-bawah">Belum punya akun? <a class="auth-tautan" href="{{ route('register') }}">Daftar</a></p>
</x-auth-layout>