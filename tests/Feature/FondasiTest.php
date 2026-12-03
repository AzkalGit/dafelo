<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FondasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_peran_bawaan_user_dan_tidak_bisa_diisi_massal(): void
    {
        $user = User::create([
            'name' => 'Coba',
            'email' => 'coba@dafelo.test',
            'password' => 'rahasia123',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->assertSame(User::ROLE_USER, $user->fresh()->role);
        $this->assertFalse($user->fresh()->isAdmin());
    }

    public function test_state_admin_menghasilkan_admin(): void
    {
        $this->assertTrue(User::factory()->admin()->create()->isAdmin());
    }

    public function test_rating_hanya_dihitung_dari_ulasan_tampil(): void
    {
        $varian = Variant::factory()->create();
        $a = Review::factory()->create(['variant_id' => $varian->id, 'rating' => 5]);
        Review::factory()->create(['variant_id' => $varian->id, 'rating' => 3]);

        $this->assertEquals(4.0, (float) $varian->fresh()->rating);
        $this->assertSame(2, $varian->fresh()->reviews_count);

        $a->forceFill(['status' => Review::STATUS_DISEMBUNYIKAN])->save();
        $this->assertEquals(3.0, (float) $varian->fresh()->rating);
        $this->assertSame(1, $varian->fresh()->reviews_count);

        Review::where('variant_id', $varian->id)->where('status', Review::STATUS_TAMPIL)->first()->delete();
        $this->assertEquals(0.0, (float) $varian->fresh()->rating);
        $this->assertSame(0, $varian->fresh()->reviews_count);
    }

    public function test_satu_user_hanya_boleh_satu_ulasan_per_varian(): void
    {
        $user = User::factory()->create();
        $varian = Variant::factory()->create();
        Review::factory()->create(['user_id' => $user->id, 'variant_id' => $varian->id]);

        $this->expectException(QueryException::class);
        Review::factory()->create(['user_id' => $user->id, 'variant_id' => $varian->id]);
    }

    public function test_label_harga_dan_rating(): void
    {
        $varian = Variant::factory()->create(['price_m' => 12000, 'price_l' => null]);

        $this->assertSame('Rp 12.000', $varian->hargaLabel('m'));
        $this->assertSame('Belum tersedia', $varian->hargaLabel('l'));
        $this->assertSame('Belum ada ulasan', $varian->ratingLabel());

        Review::factory()->create(['variant_id' => $varian->id, 'rating' => 4]);
        $this->assertSame('4,0', $varian->fresh()->ratingLabel());
    }

    public function test_seeder_membuat_data_awal(): void
    {
        $this->seed();

        $this->assertSame(1, User::where('role', User::ROLE_ADMIN)->count());
        $this->assertSame(4, Variant::count());
        $this->assertTrue(Variant::where('reviews_count', '>', 0)->exists());
    }
}
