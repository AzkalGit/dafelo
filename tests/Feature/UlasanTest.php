<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class UlasanTest extends TestCase
{
    use RefreshDatabase;

    private function varian(string $nama = 'Original', string $status = Variant::STATUS_AKTIF): Variant
    {
        return Variant::create([
            'name' => $nama,
            'slug' => Str::slug($nama),
            'status' => $status,
        ]);
    }

    private function ulasan(User $user, Variant $variant, int $rating = 4, string $komentar = 'Enak sekali'): Review
    {
        return $user->reviews()->create([
            'variant_id' => $variant->id,
            'rating' => $rating,
            'comment' => $komentar,
        ]);
    }

    public function test_tamu_tidak_bisa_mengirim_ulasan(): void
    {
        $variant = $this->varian();

        $this->post(route('ulasan.store', $variant), ['rating' => 5, 'comment' => 'Enak sekali'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_user_bisa_mengirim_ulasan_dan_rating_terhitung(): void
    {
        $user = User::factory()->create();
        $variant = $this->varian();

        $this->actingAs($user)
            ->post(route('ulasan.store', $variant), ['rating' => 5, 'comment' => 'Enak sekali'])
            ->assertRedirect(route('varian.show', $variant));

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'variant_id' => $variant->id,
            'rating' => 5,
            'status' => Review::STATUS_TAMPIL,
        ]);
        $this->assertEquals(5.0, (float) $variant->fresh()->rating);
    }

    public function test_user_tidak_bisa_mengulas_varian_yang_sama_dua_kali(): void
    {
        $user = User::factory()->create();
        $variant = $this->varian();
        $this->ulasan($user, $variant);

        $this->actingAs($user)
            ->post(route('ulasan.store', $variant), ['rating' => 3, 'comment' => 'Ulasan kedua'])
            ->assertSessionHasErrors('comment');

        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_validasi_rating_dan_komentar(): void
    {
        $user = User::factory()->create();
        $variant = $this->varian();

        $this->actingAs($user)
            ->post(route('ulasan.store', $variant), ['rating' => 9, 'comment' => 'ok'])
            ->assertSessionHasErrors(['rating', 'comment']);

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_admin_tidak_bisa_menulis_ulasan(): void
    {
        $admin = User::factory()->admin()->create();
        $variant = $this->varian();

        $this->actingAs($admin)
            ->post(route('ulasan.store', $variant), ['rating' => 5, 'comment' => 'Enak sekali'])
            ->assertForbidden();

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_varian_nonaktif_tidak_bisa_diulas(): void
    {
        $user = User::factory()->create();
        $variant = $this->varian('Tea', Variant::STATUS_NONAKTIF);

        $this->actingAs($user)
            ->post(route('ulasan.store', $variant), ['rating' => 5, 'comment' => 'Enak sekali'])
            ->assertNotFound();
    }

    public function test_user_bisa_mengubah_ulasan_sendiri(): void
    {
        $user = User::factory()->create();
        $variant = $this->varian();
        $review = $this->ulasan($user, $variant, 4);

        $this->actingAs($user)
            ->patch(route('ulasan.update', $review), ['rating' => 2, 'comment' => 'Kurang manis'])
            ->assertRedirect(route('ulasan.mine'));

        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'rating' => 2, 'comment' => 'Kurang manis']);
        $this->assertEquals(2.0, (float) $variant->fresh()->rating);
    }

    public function test_edit_dan_ubah_ulasan_orang_lain_404(): void
    {
        $pemilik = User::factory()->create();
        $lain = User::factory()->create();
        $review = $this->ulasan($pemilik, $this->varian());

        $this->actingAs($lain)->get(route('ulasan.edit', $review))->assertNotFound();
        $this->actingAs($lain)
            ->patch(route('ulasan.update', $review), ['rating' => 1, 'comment' => 'Diubah orang lain'])
            ->assertNotFound();

        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'comment' => 'Enak sekali']);
    }

    public function test_user_bisa_menghapus_ulasan_sendiri(): void
    {
        $user = User::factory()->create();
        $variant = $this->varian();
        $review = $this->ulasan($user, $variant, 5);

        $this->actingAs($user)
            ->delete(route('ulasan.destroy', $review))
            ->assertRedirect(route('ulasan.mine'));

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
        $this->assertEquals(0.0, (float) $variant->fresh()->rating);
    }

    public function test_hapus_ulasan_orang_lain_404(): void
    {
        $pemilik = User::factory()->create();
        $lain = User::factory()->create();
        $review = $this->ulasan($pemilik, $this->varian());

        $this->actingAs($lain)->delete(route('ulasan.destroy', $review))->assertNotFound();

        $this->assertDatabaseHas('reviews', ['id' => $review->id]);
    }

    public function test_ulasan_saya_hanya_menampilkan_milik_sendiri(): void
    {
        $saya = User::factory()->create();
        $lain = User::factory()->create();
        $this->ulasan($saya, $this->varian('Original'), 4, 'Punya saya sendiri');
        $this->ulasan($lain, $this->varian('Coconut'), 3, 'Punya orang lain');

        $this->actingAs($saya)->get(route('ulasan.mine'))
            ->assertOk()
            ->assertSee('Punya saya sendiri')
            ->assertDontSee('Punya orang lain');
    }

    public function test_ulasan_saya_butuh_login_dan_form_tampil_di_detail(): void
    {
        $variant = $this->varian();

        $this->get(route('ulasan.mine'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('varian.show', $variant))
            ->assertOk()
            ->assertSee('Tulis ulasanmu');
    }
}
