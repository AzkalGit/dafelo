<?php

namespace App\Models;

use Database\Factories\VariantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'image', 'image_pouch', 'image_small', 'price_s', 'price_m', 'price_l', 'status'])]
class Variant extends Model
{
    /** @use HasFactory<VariantFactory> */
    use HasFactory;

    public const STATUS_AKTIF = 'aktif';

    public const STATUS_NONAKTIF = 'nonaktif';

    /** Kemasan P, S, L: kolom harga dan kolom gambarnya. Ubah pemetaan di sini saja. */
    public const KEMASAN = [
        'P' => ['harga' => 'price_s', 'gambar' => 'image_pouch'],
        'S' => ['harga' => 'price_m', 'gambar' => 'image_small'],
        'L' => ['harga' => 'price_l', 'gambar' => 'image'],
    ];

    protected function casts(): array
    {
        return [
            'price_s' => 'integer',
            'price_m' => 'integer',
            'price_l' => 'integer',
            'rating' => 'decimal:1',
            'reviews_count' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    /** $ukuran: kolom harga 's', 'm', atau 'l'. */
    public function hargaLabel(string $ukuran): string
    {
        $harga = $this->{'price_'.strtolower($ukuran)};

        return $harga === null
            ? 'Belum tersedia'
            : 'Rp '.number_format($harga, 0, ',', '.');
    }

    /** $kemasan: 'P', 'S', atau 'L'. */
    public function hargaKemasan(string $kemasan): string
    {
        return $this->hargaLabel(substr(self::KEMASAN[strtoupper($kemasan)]['harga'], -1));
    }

    /** Harga terendah yang terisi (null bila semua kosong). */
    public function hargaMulai(): ?int
    {
        $harga = array_filter(
            [$this->price_s, $this->price_m, $this->price_l],
            fn ($h) => $h !== null
        );

        return $harga === [] ? null : min($harga);
    }

    public function hargaMulaiLabel(): string
    {
        $harga = $this->hargaMulai();

        return $harga === null
            ? 'Harga belum tersedia'
            : 'Mulai dari Rp '.number_format($harga, 0, ',', '.');
    }

    public function ratingLabel(): string
    {
        return (int) $this->reviews_count === 0
            ? 'Belum ada ulasan'
            : number_format((float) $this->rating, 1, ',', '.');
    }

    /** $kemasan: 'P', 'S', atau 'L' (bawaan L = gambar utama). */
    public function imageUrl(string $kemasan = 'L'): ?string
    {
        $kolom = self::KEMASAN[strtoupper($kemasan)]['gambar'] ?? 'image';
        $path = $this->{$kolom};

        return $path ? asset('storage/'.$path) : null;
    }

    /** Rata-rata dan jumlah hanya dari ulasan berstatus tampil. */
    public function hitungUlangRating(): void
    {
        $query = fn () => $this->reviews()->where('status', Review::STATUS_TAMPIL);

        $data = [
            'rating' => round((float) $query()->avg('rating'), 1),
            'reviews_count' => $query()->count(),
        ];

        $this->newQuery()->whereKey($this->getKey())->update($data);
        $this->forceFill($data)->syncOriginal();
    }
}
