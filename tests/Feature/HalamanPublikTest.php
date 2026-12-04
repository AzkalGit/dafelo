<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanPublikTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menampilkan_empat_varian_rating_tertinggi(): void
    {
        Variant::factory()->create(['name' => 'Alfa', 'slug' => 'alfa', 'rating' => 5.0]);
        Variant::factory()->create(['name' => 'Bravo', 'slug' => 'bravo', 'rating' => 4.0]);
        Variant::factory()->create(['name' => 'Charlie', 'slug' => 'charlie', 'rating' => 3.0]);
        Variant::factory()->create(['name' => 'Delta', 'slug' => 'delta', 'rating' => 2.5]);
        Variant::factory()->create(['name' => 'Echo', 'slug' => 'echo', 'rating' => 2.0]);

        $respons = $this->get(route('home'));

        $respons->assertOk();
        $respons->assertSee('Alfa');
        $respons->assertSee('Bravo');
        $respons->assertSee('Charlie');
        $respons->assertSee('Delta');
        $respons->assertDontSee('Echo');
    }

    public function test_menu_hanya_menampilkan_varian_aktif(): void
    {
        Variant::factory()->create(['name' => 'Melati', 'slug' => 'melati']);
        Variant::factory()->nonaktif()->create(['name' => 'Kenanga', 'slug' => 'kenanga']);

        $respons = $this->get(route('varian.index'));

        $respons->assertOk();
        $respons->assertSee('Melati');
        $respons->assertDontSee('Kenanga');
    }

    public function test_detail_varian_aktif_tampil(): void
    {
        $variant = Variant::factory()->create(['name' => 'Melati', 'slug' => 'melati']);

        $this->get(route('varian.show', $variant))
            ->assertOk()
            ->assertSee('Melati');
    }

    public function test_detail_varian_nonaktif_adalah_404(): void
    {
        $variant = Variant::factory()->nonaktif()->create(['name' => 'Kenanga', 'slug' => 'kenanga']);

        $this->get(route('varian.show', $variant))->assertNotFound();
    }

    public function test_detail_varian_tidak_dikenal_adalah_404(): void
    {
        $this->get('/menu/tidak-ada')->assertNotFound();
    }

    public function test_detail_hanya_menampilkan_ulasan_tampil(): void
    {
        $variant = Variant::factory()->create(['name' => 'Melati', 'slug' => 'melati']);
        $penulis = User::factory()->create(['name' => 'Budi Penulis']);
        $penulisLain = User::factory()->create(['name' => 'Sari Tersembunyi']);

        Review::factory()->create([
            'user_id' => $penulis->id,
            'variant_id' => $variant->id,
            'rating' => 5,
            'comment' => 'Enak sekali rasanya',
            'status' => Review::STATUS_TAMPIL,
        ]);
        Review::factory()->create([
            'user_id' => $penulisLain->id,
            'variant_id' => $variant->id,
            'rating' => 1,
            'comment' => 'Komentar yang disembunyikan',
            'status' => Review::STATUS_DISEMBUNYIKAN,
        ]);

        $respons = $this->get(route('varian.show', $variant));

        $respons->assertOk();
        $respons->assertSee('Budi Penulis');
        $respons->assertSee('Enak sekali rasanya');
        $respons->assertDontSee('Komentar yang disembunyikan');
    }

    public function test_tamu_melihat_ajakan_masuk_di_detail(): void
    {
        $variant = Variant::factory()->create(['name' => 'Melati', 'slug' => 'melati']);

        $this->get(route('varian.show', $variant))
            ->assertSee('Masuk untuk menulis ulasan');
    }

    public function test_halaman_tentang_dan_kontak_terbuka(): void
    {
        $this->get(route('tentang'))->assertOk();
        $this->get(route('kontak'))->assertOk();
    }
}
