<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VariantRequest;
use App\Models\Variant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VariantController extends Controller
{
    private const KOLOM = ['name', 'slug', 'description', 'price_s', 'price_m', 'price_l', 'status'];

    public function index(): View
    {
        $varians = Variant::orderBy('name')->get();

        return view('admin.variants.index', compact('varians'));
    }

    public function create(): View
    {
        Gate::authorize('create', Variant::class);

        return view('admin.variants.create');
    }

    public function store(VariantRequest $request): RedirectResponse
    {
        Gate::authorize('create', Variant::class);

        $data = $request->safe()->only(self::KOLOM);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('varian', 'public');
        }

        Variant::create($data);

        return redirect()->route('admin.varian.index')->with('status', 'Varian berhasil ditambahkan.');
    }

    public function edit(Variant $variant): View
    {
        Gate::authorize('update', $variant);

        return view('admin.variants.edit', compact('variant'));
    }

    public function update(VariantRequest $request, Variant $variant): RedirectResponse
    {
        Gate::authorize('update', $variant);

        $data = $request->safe()->only(self::KOLOM);

        if ($request->hasFile('image')) {
            $this->hapusGambar($variant);
            $data['image'] = $request->file('image')->store('varian', 'public');
        }

        $variant->update($data);

        return redirect()->route('admin.varian.index')->with('status', 'Varian berhasil diperbarui.');
    }

    public function destroy(Variant $variant): RedirectResponse
    {
        Gate::authorize('delete', $variant);

        $this->hapusGambar($variant);
        $variant->delete();

        return redirect()->route('admin.varian.index')->with('status', 'Varian dan ulasannya berhasil dihapus.');
    }

    private function hapusGambar(Variant $variant): void
    {
        if ($variant->image) {
            Storage::disk('public')->delete($variant->image);
        }
    }
}
