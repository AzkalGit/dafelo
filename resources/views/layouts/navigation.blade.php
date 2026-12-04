@php
    $menu = [
        ['Beranda', 'home', 'home'],
        ['Menu', 'varian.index', 'varian.*'],
        ['Tentang', 'tentang', 'tentang'],
        ['Kontak', 'kontak', 'kontak'],
    ];
    if (auth()->check() && ! auth()->user()->isAdmin()) {
        $menu[] = ['Ulasan Saya', 'ulasan.mine', 'ulasan.*'];
    }
    if (auth()->check() && auth()->user()->isAdmin()) {
        $menu[] = ['Panel Admin', 'admin.dashboard', 'admin.*'];
    }
    $menu = array_filter($menu, fn ($butir) => Route::has($butir[1]));
@endphp

<nav class="navbar" x-data="{ buka: false }">
    <div class="navbar-isi wadah">
        <a href="{{ route('home') }}" class="logo-navbar">
            <span class="logo-kotak"><x-logo-mangga /></span>
            <span class="logo-nama">Dafélo</span>
        </a>

        <ul class="navbar-menu">
            @foreach ($menu as [$label, $rute, $pola])
                <li>
                    <a href="{{ route($rute) }}" class="navbar-tautan {{ request()->routeIs($pola) ? 'aktif' : '' }}">{{ $label }}</a>
                </li>
            @endforeach
        </ul>

        <div class="navbar-akun">
            @auth
                <a href="{{ route('profile.edit') }}" class="navbar-nama">{{ Auth::user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="tombol-garis">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="tautan-masuk">Masuk</a>
                <a href="{{ route('register') }}" class="tombol-utama">Daftar</a>
            @endauth
        </div>

        <button type="button" class="navbar-burger" @click="buka = ! buka" aria-label="Buka menu" :aria-expanded="buka">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <div class="navbar-geser" x-show="buka" x-cloak>
        <ul class="navbar-geser-menu">
            @foreach ($menu as [$label, $rute, $pola])
                <li>
                    <a href="{{ route($rute) }}" class="navbar-tautan {{ request()->routeIs($pola) ? 'aktif' : '' }}">{{ $label }}</a>
                </li>
            @endforeach
        </ul>

        <div class="navbar-geser-akun">
            @auth
                <a href="{{ route('profile.edit') }}" class="navbar-nama">{{ Auth::user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="tombol-garis">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="tautan-masuk">Masuk</a>
                <a href="{{ route('register') }}" class="tombol-utama">Daftar</a>
            @endauth
        </div>
    </div>
</nav>