<?php

namespace App\Http\Requests\Admin;

use App\Models\Variant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VariantRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Akses admin dijaga middleware `can:viewAny` di rute dan Gate di controller.
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => Str::slug((string) $this->input('name'))]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $variant = $this->route('variant');

        $aturan = [
            'name' => ['required', 'string', 'max:100', Rule::unique('variants', 'name')->ignore($variant)],
            'slug' => ['required', Rule::unique('variants', 'slug')->ignore($variant)],
            'description' => ['required', 'string', 'max:2000'],
            'status' => ['required', Rule::in([Variant::STATUS_AKTIF, Variant::STATUS_NONAKTIF])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        foreach (['price_s', 'price_m', 'price_l'] as $kolom) {
            $aturan[$kolom] = ['nullable', 'integer', 'min:0', 'max:1000000'];
        }

        return $aturan;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        $pesan = [
            'name.required' => 'Nama varian wajib diisi.',
            'name.max' => 'Nama varian maksimal 100 karakter.',
            'name.unique' => 'Nama varian sudah dipakai.',
            'slug.required' => 'Nama harus memuat huruf atau angka.',
            'slug.unique' => 'Nama ini menghasilkan alamat (slug) yang sudah dipakai varian lain.',
            'description.required' => 'Deskripsi wajib diisi.',
            'description.max' => 'Deskripsi maksimal 2000 karakter.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];

        foreach (['price_s' => 'S', 'price_m' => 'M', 'price_l' => 'L'] as $kolom => $ukuran) {
            $pesan["{$kolom}.integer"] = "Harga {$ukuran} harus berupa angka bulat (rupiah).";
            $pesan["{$kolom}.min"] = "Harga {$ukuran} tidak boleh negatif.";
            $pesan["{$kolom}.max"] = "Harga {$ukuran} terlalu besar.";
        }

        return $pesan;
    }
}
