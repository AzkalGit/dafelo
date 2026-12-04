<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Review::class);

        $filter = $request->query('status');
        if (! in_array($filter, [Review::STATUS_TAMPIL, Review::STATUS_DISEMBUNYIKAN], true)) {
            $filter = null;
        }

        $ulasan = Review::with(['user', 'variant'])
            ->when($filter, fn ($query) => $query->where('status', $filter))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reviews.index', compact('ulasan', 'filter'));
    }

    public function status(Review $review): RedirectResponse
    {
        Gate::authorize('moderate', $review);

        $baru = $review->status === Review::STATUS_TAMPIL
            ? Review::STATUS_DISEMBUNYIKAN
            : Review::STATUS_TAMPIL;

        $review->forceFill(['status' => $baru])->save();

        return back()->with('status', $baru === Review::STATUS_TAMPIL
            ? 'Ulasan ditampilkan kembali.'
            : 'Ulasan disembunyikan.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        Gate::authorize('moderate', $review);

        $review->delete();

        return back()->with('status', 'Ulasan dihapus.');
    }
}
