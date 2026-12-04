<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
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
            function (string $nama) {
                $slug = Str::slug($nama);

                return Variant::create([
                    'name' => $nama,
                    'slug' => $slug,
                    'description' => "Deskripsi contoh varian {$nama} (data contoh, ganti dengan data asli).",
                    'image' => $this->salinGambar($slug, 'large'),
                    'image_pouch' => $this->salinGambar($slug, 'pouch'),
                    'image_small' => $this->salinGambar($slug, 'small'),
                    'price_s' => 8000,
                    'price_m' => 12000,
                    'price_l' => 16000,
                ]);
            }
        );

        // [indeks pengguna, indeks varian, rating, komentar] (semua data contoh)
        $ulasan = [
            [0, 0, 5, 'Rasanya pas, ulasan contoh.'],
            [1, 0, 4, 'Enak dan segar, ulasan contoh.'],
            [2, 0, 5, 'Mantap, ulasan contoh.'],
            [3, 0, 4, 'Mangga dan yogurtnya seimbang, ulasan contoh.'],
            [0, 1, 4, 'Kelapanya terasa, ulasan contoh.'],
            [3, 1, 3, 'Lumayan, ulasan contoh.'],
            [1, 1, 5, 'Segar diminum dingin, ulasan contoh.'],
            [2, 1, 4, 'Cocok untuk yang suka kelapa, ulasan contoh.'],
            [1, 2, 5, 'Teh hijaunya wangi, ulasan contoh.'],
            [2, 2, 4, 'Tidak terlalu manis, ulasan contoh.'],
            [3, 2, 3, 'Rasa tehnya agak samar, ulasan contoh.'],
            [2, 3, 4, 'Manisnya pas, ulasan contoh.'],
            [0, 3, 3, 'Biasa saja tapi enak, ulasan contoh.'],
            [1, 3, 4, 'Cocok diminum santai, ulasan contoh.'],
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

    /** Salin gambar sumber ke disk public, kembalikan path-nya (null bila berkas tidak ada). */
    private function salinGambar(string $slug, string $kemasan): ?string
    {
        $sumber = database_path("seeders/images/{$slug}-{$kemasan}.jpeg");

        if (! is_file($sumber)) {
            return null;
        }

        $tujuan = "varian/{$slug}-{$kemasan}.jpeg";
        Storage::disk('public')->put($tujuan, file_get_contents($sumber));

        return $tujuan;
    }
}
