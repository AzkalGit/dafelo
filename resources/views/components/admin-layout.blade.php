@props(['judul' => 'Panel Admin'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $judul }} · {{ config('app.name', 'Dafélo') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:600,700|nunito:400,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="stylesheet" href="{{ asset('css/dafelo.css') }}">
        <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    </head>
    <body class="halaman halaman-admin">
        <header class="admin-bar">
            <div class="admin-bar-isi wadah">
                <a href="{{ route('admin.dashboard') }}" class="logo-navbar">
                    <span class="logo-kotak"><x-logo-mangga /></span>
                    <span class="logo-nama">Dafélo Admin</span>
                </a>

                <nav class="admin-menu" aria-label="Menu admin">
                    <a href="{{ route('admin.dashboard') }}" class="navbar-tautan {{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.varian.index') }}" class="navbar-tautan {{ request()->routeIs('admin.varian.*') ? 'aktif' : '' }}">Varian</a>
                    <a href="{{ route('admin.ulasan.index') }}" class="navbar-tautan {{ request()->routeIs('admin.ulasan.*') ? 'aktif' : '' }}">Ulasan</a>
                    <a href="{{ route('home') }}" class="navbar-tautan">Lihat situs</a>
                </nav>

                <form method="POST" action="{{ route('logout') }}" class="admin-keluar">
                    @csrf
                    <button type="submit" class="tombol-garis">Keluar</button>
                </form>
            </div>
        </header>

        <main class="admin-isi wadah">
            @if (session('status'))
                <p class="notifikasi" role="status">{{ session('status') }}</p>
            @endif

            {{ $slot }}
        </main>
    </body>
</html>