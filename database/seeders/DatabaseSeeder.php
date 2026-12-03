<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin Dafélo',
            'email' => 'admin@dafelo.test',
            'password' => 'admin12345',
        ]);

        $pengguna = collect(['Budi', 'Sari', 'Andi', 'Rina'])->map(
            fn (string $nama) => User::factory()->create([
                'name' => $nama,
                'email' => Str::lower($nama).'@dafelo.test',
            ])
        );

        $varian = collect(['Original', 'Coconut', 'Green Tea', 'Tea'])->map(
            fn (string $nama) => Variant::create([
                'name' => $nama,
                'slug' => Str::slug($nama),
                'description' => "Deskripsi contoh varian {$nama} (data contoh, ganti dengan data asli).",
                'price_s' => 8000,
                'price_m' => 12000,
                'price_l' => 16000,
            ])
        );

        // [indeks pengguna, indeks varian, rating, komentar]
        $ulasan = [
            [0, 0, 5, 'Rasanya pas, ulasan contoh.'],
            [1, 0, 4, 'Enak dan segar, ulasan contoh.'],
            [2, 0, 5, 'Mantap, ulasan contoh.'],
            [0, 1, 4, 'Kelapanya terasa, ulasan contoh.'],
            [3, 1, 3, 'Lumayan, ulasan contoh.'],
            [1, 2, 5, 'Teh hijaunya wangi, ulasan contoh.'],
            [2, 3, 4, 'Manisnya pas, ulasan contoh.'],
        ];

        foreach ($ulasan as [$u, $v, $rating, $komentar]) {
            Review::create([
                'user_id' => $pengguna[$u]->id,
                'variant_id' => $varian[$v]->id,
                'rating' => $rating,
                'comment' => $komentar,
            ]);
        }

        $varian->each->hitungUlangRating();
    }
}
