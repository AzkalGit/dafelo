<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TampilanE3Test extends TestCase
{
    use RefreshDatabase;

    private function buatVarian(string $nama, string $status = Variant::STATUS_AKTIF): Variant
    {
        return Variant::create([
            'name' => $nama,
            'slug' => str($nama)->slug()->toString(),
            'description' => 'Contoh',
            'price_s' => 8000,
            'price_m' => 12000,
            'price_l' => 16000,
            'status' => $status,
        ]);
    }

    public function test_beranda_menampilkan_maksimal_empat_unggulan(): void
    {
        foreach (['Rasa A', 'Rasa B', 'Rasa C', 'Rasa D', 'Rasa E'] as $nama) {
            $this->buatVarian($nama);
        }

        $this->get('/')
            ->assertOk()
            ->assertSee('Rasa D')
            ->assertDontSee('Rasa E');
    }

    public function test_beranda_tanpa_gambar_tidak_menampilkan_gambar_hero(): void
    {
        $this->buatVarian('Rasa A');

        $this->get('/')->assertOk()->assertDontSee('hero-gambar');
    }

    public function test_tentang_menampilkan_varian_aktif_dari_database(): void
    {
        $this->buatVarian('Rasa Aktif');
        $this->buatVarian('Rasa Mati', Variant::STATUS_NONAKTIF);

        $this->get('/tentang')
            ->assertOk()
            ->assertSee('Rasa Aktif')
            ->assertDontSee('Rasa Mati');
    }

    public function test_tentang_menyebut_tiga_kemasan(): void
    {
        $this->get('/tentang')
            ->assertOk()
            ->assertSee('tiga kemasan (P, S, L)')
            ->assertSee('Cara Kerja Ulasan');
    }

    public function test_banner_contoh_seragam_di_tentang_dan_kontak(): void
    {
        $this->get('/tentang')->assertSee('catatan-contoh')->assertDontSee('tentang-catatan');
        $this->get('/kontak')->assertSee('catatan-contoh')->assertDontSee('kontak-catatan');
    }

    public function test_hero_menampilkan_ulasan_terbaru_yang_tampil(): void
    {
        $variant = Variant::factory()->create(['name' => 'Rasa A', 'slug' => 'rasa-a']);
        $penulis = User::factory()->create(['name' => 'Budi Hero']);

        Review::factory()->create([
            'user_id' => $penulis->id,
            'variant_id' => $variant->id,
            'rating' => 5,
            'comment' => 'Segar sekali rasanya',
            'status' => Review::STATUS_TAMPIL,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('hero-ulasan')
            ->assertSee('hero-statistik')
            ->assertSee('Segar sekali rasanya')
            ->assertSee('Budi Hero');
    }

    public function test_hero_tidak_menampilkan_ulasan_yang_disembunyikan(): void
    {
        $variant = Variant::factory()->create(['name' => 'Rasa A', 'slug' => 'rasa-a']);
        $penulis = User::factory()->create();

        Review::factory()->create([
            'user_id' => $penulis->id,
            'variant_id' => $variant->id,
            'rating' => 1,
            'comment' => 'Komentar rahasia admin',
            'status' => Review::STATUS_DISEMBUNYIKAN,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('hero-ulasan')
            ->assertDontSee('Komentar rahasia admin');
    }

    public function test_hero_tanpa_ulasan_tidak_menampilkan_kartu_ulasan(): void
    {
        Variant::factory()->create(['name' => 'Rasa A', 'slug' => 'rasa-a']);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('hero-ulasan')
            ->assertDontSee('hero-statistik');
    }
}
