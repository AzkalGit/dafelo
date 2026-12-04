@props(['judul' => 'Masuk', 'sub' => null])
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
        <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    </head>
    <body class="halaman-auth">
        <div class="auth-bungkus">
            <a href="{{ route('home') }}" class="auth-logo">
                <span class="logo-kotak"><x-logo-mangga /></span>
                <span class="logo-nama">Dafélo</span>
            </a>

            <div class="auth-kartu">
                <h1 class="auth-judul">{{ $judul }}</h1>
                @if ($sub)
                    <p class="auth-sub">{{ $sub }}</p>
                @endif

                {{ $slot }}
            </div>

            <a href="{{ route('home') }}" class="auth-kembali">&larr; Kembali ke beranda</a>
        </div>
    </body>
</html>