<?php

namespace Tests\Feature;

use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class KemasanTampilanTest extends TestCase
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
    public function harga_mulai_memakai_harga_terendah_yang_terisi(): void
    {
        $varian = $this->buatVarian(['price_s' => null]);

        $this->assertSame(12000, $varian->hargaMulai());
        $this->assertSame('Mulai dari Rp 12.000', $varian->hargaMulaiLabel());
    }

    #[Test]
    public function harga_mulai_kosong_bila_semua_harga_kosong(): void
    {
        $varian = $this->buatVarian(['price_s' => null, 'price_m' => null, 'price_l' => null]);

        $this->assertNull($varian->hargaMulai());
        $this->assertSame('Harga belum tersedia', $varian->hargaMulaiLabel());
    }

    #[Test]
    public function kartu_menu_menampilkan_mulai_dari(): void
    {
        $this->buatVarian();

        $this->get('/menu')
            ->assertOk()
            ->assertSee('Mulai dari Rp 8.000')
            ->assertDontSee('Ukuran S');
    }

    #[Test]
    public function detail_menampilkan_kemasan_p_s_l_dan_tiga_gambar(): void
    {
        $varian = $this->buatVarian([
            'image' => 'varian/o-large.jpeg',
            'image_pouch' => 'varian/o-pouch.jpeg',
            'image_small' => 'varian/o-small.jpeg',
        ]);

        $this->get(route('varian.show', $varian))
            ->assertOk()
            ->assertSee('Rp 8.000')
            ->assertSee('Rp 12.000')
            ->assertSee('Rp 16.000')
            ->assertSee('varian/o-pouch.jpeg', false)
            ->assertSee('varian/o-small.jpeg', false)
            ->assertSee('varian/o-large.jpeg', false)
            ->assertDontSee('Medium')
            ->assertDontSee('Small');
    }
}
