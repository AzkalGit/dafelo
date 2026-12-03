<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use App\Models\Variant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function store(ReviewRequest $request, Variant $variant): RedirectResponse
    {
        abort_unless($variant->status === Variant::STATUS_AKTIF, 404);
        Gate::authorize('create', Review::class);

        $user = $request->user();

        if ($variant->reviews()->where('user_id', $user->id)->exists()) {
            return back()->withErrors(['comment' => 'Kamu sudah menulis ulasan untuk varian ini.']);
        }

        $user->reviews()->create([
            'variant_id' => $variant->id,
            'rating' => $request->validated('rating'),
            'comment' => $request->validated('comment'),
        ]);

        return redirect()->route('varian.show', $variant)
            ->with('status', 'Ulasanmu sudah dikirim. Terima kasih!');
    }

    public function mine(Request $request): View
    {
        $daftar = $request->user()->reviews()
            ->with('variant')
            ->latest()
            ->get();

        return view('reviews.mine', compact('daftar'));
    }

    public function edit(Review $review): View
    {
        Gate::authorize('update', $review);

        $review->load('variant');

        return view('reviews.edit', compact('review'));
    }

    public function update(ReviewRequest $request, Review $review): RedirectResponse
    {
        Gate::authorize('update', $review);

        $review->update([
            'rating' => $request->validated('rating'),
            'comment' => $request->validated('comment'),
        ]);

        return redirect()->route('ulasan.mine')
            ->with('status', 'Ulasan berhasil diperbarui.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        Gate::authorize('delete', $review);

        $review->delete();

        return redirect()->route('ulasan.mine')
            ->with('status', 'Ulasan berhasil dihapus.');
    }
}
