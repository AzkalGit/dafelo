<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VariantController extends Controller
{
    public function index(): View
    {
        $varians = Variant::aktif()->orderBy('name')->get();

        return view('variants.index', compact('varians'));
    }

    public function show(Request $request, Variant $variant): View
    {
        abort_unless($variant->status === Variant::STATUS_AKTIF, 404);

        $ulasan = $variant->reviews()
            ->where('status', Review::STATUS_TAMPIL)
            ->with('user')
            ->latest()
            ->get();

        $user = $request->user();
        $ulasanSaya = $user
            ? $variant->reviews()->where('user_id', $user->id)->first()
            : null;
        $bisaMenulis = $user !== null && ! $user->isAdmin() && $ulasanSaya === null;

        return view('variants.show', compact('variant', 'ulasan', 'ulasanSaya', 'bisaMenulis'));
    }
}
