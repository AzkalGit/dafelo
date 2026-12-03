<?php

namespace App\Http\Controllers;

use App\Models\Variant;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $unggulan = Variant::aktif()
            ->orderByDesc('rating')
            ->orderBy('name')
            ->take(3)
            ->get();

        return view('home', compact('unggulan'));
    }
}
