<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Variant;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $unggulan = Variant::aktif()
            ->orderByDesc('rating')
            ->orderBy('name')
            ->take(4)
            ->get();

        $ulasanTampil = Review::where('status', Review::STATUS_TAMPIL)
            ->whereHas('variant', fn ($query) => $query->aktif());

        $ulasanHero = (clone $ulasanTampil)
            ->with(['user', 'variant'])
            ->latest()
            ->first();

        $jumlahUlasan = (clone $ulasanTampil)->count();
        $rataRata = $jumlahUlasan > 0
            ? number_format((float) (clone $ulasanTampil)->avg('rating'), 1, ',', '.')
            : null;

        return view('home', compact('unggulan', 'ulasanHero', 'jumlahUlasan', 'rataRata'));
    }
}
