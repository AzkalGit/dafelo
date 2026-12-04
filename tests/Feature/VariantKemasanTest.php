<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\Variant;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class VariantKemasanTest extends TestCase
{
    use RefreshDatabase;

    private function buatVarian(array $tambahan = []): Variant
    {
        return Variant::create(array_merge([
            'name' => 'Original',
            'slug' => 'original',
            'price_s' => 8000,
            'price_m' => 12000,
            'price_l' => 16000,
        ], $tambahan));
    }

    #[Test]
    public function harga_kemasan_p_s_l_memakai_kolom_yang_benar(): void
    {
        $varian = $this->buatVarian();

        $this->assertSame('Rp 8.000', $varian->hargaKemasan('P'));
        $this->assertSame('Rp 12.000', $varian->hargaKemasan('S'));
        $this->assertSame('Rp 16.000', $varian->hargaKemasan('L'));
        $this->assertSame('Rp 8.000', $varian->hargaKemasan('p'));
    }

    #[Test]
    public function harga_kosong_tampil_belum_tersedia(): void
    {
        $varian = $this->buatVarian(['price_s' => null]);

        $this->assertSame('Belum tersedia', $varian->hargaKemasan('P'));
    }

    #[Test]
    public function gambar_per_kemasan_dan_bawaan_large(): void
    {
        $varian = $this->buatVarian([
            'image' => 'varian/o-large.jpeg',
            'image_pouch' => 'varian/o-pouch.jpeg',
            'image_small' => 'varian/o-small.jpeg',
        ]);

        $this->assertStringContainsString('varian/o-pouch.jpeg', $varian->imageUrl('P'));
        $this->assertStringContainsString('varian/o-small.jpeg', $varian->imageUrl('S'));
        $this->assertStringContainsString('varian/o-large.jpeg', $varian->imageUrl('L'));
        $this->assertStringContainsString('varian/o-large.jpeg', $varian->imageUrl());
    }

    #[Test]
    public function tanpa_gambar_hasilnya_null(): void
    {
        $varian = $this->buatVarian();

        $this->assertNull($varian->imageUrl());
        $this->assertNull($varian->imageUrl('P'));
    }

    #[Test]
    public function seeder_membuat_empat_varian_dengan_tiga_gambar_dan_rating(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, Variant::count());

        foreach (Variant::all() as $varian) {
            foreach (['image', 'image_pouch', 'image_small'] as $kolom) {
                $this->assertNotNull($varian->{$kolom}, "{$varian->name} kolom {$kolom} kosong");
                Storage::disk('public')->assertExists($varian->{$kolom});
            }

            $jumlah = Review::where('variant_id', $varian->id)->count();
            $this->assertGreaterThan(0, $jumlah);
            $this->assertLessThanOrEqual(4, $jumlah);
            $this->assertSame($jumlah, (int) $varian->reviews_count);
            $this->assertGreaterThan(0, (float) $varian->rating);
        }
    }
}
