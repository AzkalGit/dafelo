<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\User;
use App\Models\Variant;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $rata = Review::where('status', Review::STATUS_TAMPIL)->avg('rating');

        // [label, nilai, catatan]
        $kartu = [
            ['Varian', Variant::count(), Variant::aktif()->count().' aktif'],
            ['Ulasan', Review::count(), Review::where('status', Review::STATUS_DISEMBUNYIKAN)->count().' disembunyikan'],
            ['Pengguna', User::where('role', User::ROLE_USER)->count(), 'akun user'],
            ['Rating rata-rata', $rata === null ? '-' : number_format((float) $rata, 1, ',', '.'), 'dari ulasan tampil'],
        ];

        $ulasanTerbaru = Review::with(['user', 'variant'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('kartu', 'ulasanTerbaru'));
    }
}
