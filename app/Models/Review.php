<?php

namespace App\Models;

use Database\Factories\ReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['user_id', 'variant_id', 'rating', 'comment'])]
class Review extends Model
{
    /** @use HasFactory<ReviewFactory> */
    use HasFactory;

    public const STATUS_TAMPIL = 'tampil';

    public const STATUS_DISEMBUNYIKAN = 'disembunyikan';

    protected static function booted(): void
    {
        static::saved(fn (Review $review) => $review->variant?->hitungUlangRating());
        static::deleted(fn (Review $review) => $review->variant?->hitungUlangRating());
    }

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(Variant::class);
    }

    public function bintangLabel(): string
    {
        return str_repeat('★', $this->rating).str_repeat('☆', 5 - $this->rating);
    }

    public function tanggalLabel(): string
    {
        return $this->created_at->locale('id')->translatedFormat('j F Y');
    }

    public function komentarRingkas(int $batas = 100): string
    {
        return Str::limit($this->comment, $batas);
    }
}
