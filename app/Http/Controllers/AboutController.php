<?php

namespace App\Http\Controllers;

use App\Models\Variant;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        $varians = Variant::aktif()->orderBy('name')->get();

        return view('about', compact('varians'));
    }
}
