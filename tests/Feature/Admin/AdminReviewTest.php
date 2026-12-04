<?php

namespace Tests\Feature\Admin;

use App\Models\Review;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReviewTest extends TestCase
{
    use RefreshDatabase;

    private function buatVarian(string $nama = 'Original'): Variant
    {
        return Variant::create([
            'name' => $nama,
            'slug' => strtolower($nama),
            'description' => 'Varian contoh',
            'status' => Variant::STATUS_AKTIF,
        ]);
    }

    private function buatUlasan(
        User $user,
        Variant $variant,
        int $rating = 5,
        string $komentar = 'Enak sekali dan segar',
        string $status = Review::STATUS_TAMPIL,
    ): Review {
        $ulasan = new Review([
            'user_id' => $user->id,
            'variant_id' => $variant->id,
            'rating' => $rating,
            'comment' => $komentar,
        ]);
        $ulasan->forceFill(['status' => $status])->save();

        return $ulasan;
    }

    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get(route('admin.ulasan.index'))->assertRedirect(route('login'));
    }

    public function test_user_biasa_ditolak_dari_moderasi(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.ulasan.index'))
            ->assertForbidden();
    }

    public function test_admin_melihat_daftar_ulasan(): void
    {
        $varian = $this->buatVarian('Coconut');
        $this->buatUlasan(User::factory()->create(), $varian, 4, 'Kelapanya terasa banget');

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.ulasan.index'))
            ->assertOk()
            ->assertSee('Coconut')
            ->assertSee('Kelapanya terasa banget');
    }

    public function test_filter_status_hanya_menampilkan_status_terpilih(): void
    {
        $varian = $this->buatVarian();
        [$a, $b] = User::factory()->count(2)->create();
        $this->buatUlasan($a, $varian, 5, 'Komentar tampil unik');
        $this->buatUlasan($b, $varian, 3, 'Komentar sembunyi unik', Review::STATUS_DISEMBUNYIKAN);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.ulasan.index', ['status' => Review::STATUS_DISEMBUNYIKAN]))
            ->assertOk()
            ->assertSee('Komentar sembunyi unik')
            ->assertDontSee('Komentar tampil unik');
    }

    public function test_admin_menyembunyikan_ulasan_dan_rating_dihitung_ulang(): void
    {
        $varian = $this->buatVarian();
        [$a, $b] = User::factory()->count(2)->create();
        $this->buatUlasan($a, $varian, 5);
        $rendah = $this->buatUlasan($b, $varian, 3);

        $this->assertEquals(4.0, (float) $varian->fresh()->rating);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.ulasan.status', $rendah))
            ->assertRedirect();

        $this->assertSame(Review::STATUS_DISEMBUNYIKAN, $rendah->fresh()->status);
        $this->assertEquals(5.0, (float) $varian->fresh()->rating);
    }

    public function test_admin_menampilkan_kembali_ulasan_tersembunyi(): void
    {
        $varian = $this->buatVarian();
        $ulasan = $this->buatUlasan(User::factory()->create(), $varian, 4, 'Halo', Review::STATUS_DISEMBUNYIKAN);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.ulasan.status', $ulasan))
            ->assertRedirect();

        $this->assertSame(Review::STATUS_TAMPIL, $ulasan->fresh()->status);
    }

    public function test_user_biasa_tidak_bisa_mengubah_status_ulasan(): void
    {
        $varian = $this->buatVarian();
        $pemilik = User::factory()->create();
        $ulasan = $this->buatUlasan($pemilik, $varian);

        $this->actingAs($pemilik)
            ->patch(route('admin.ulasan.status', $ulasan))
            ->assertForbidden();

        $this->assertSame(Review::STATUS_TAMPIL, $ulasan->fresh()->status);
    }

    public function test_admin_menghapus_ulasan(): void
    {
        $varian = $this->buatVarian();
        $ulasan = $this->buatUlasan(User::factory()->create(), $varian);

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.ulasan.destroy', $ulasan))
            ->assertRedirect();

        $this->assertDatabaseMissing('reviews', ['id' => $ulasan->id]);
    }

    public function test_user_biasa_tidak_bisa_menghapus_lewat_rute_admin(): void
    {
        $varian = $this->buatVarian();
        $pemilik = User::factory()->create();
        $ulasan = $this->buatUlasan($pemilik, $varian);

        $this->actingAs($pemilik)
            ->delete(route('admin.ulasan.destroy', $ulasan))
            ->assertForbidden();

        $this->assertDatabaseHas('reviews', ['id' => $ulasan->id]);
    }

    public function test_menu_panel_admin_hanya_tampil_untuk_admin(): void
    {
        $this->get(route('home'))->assertDontSee('Panel Admin');

        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertDontSee('Panel Admin');

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('home'))
            ->assertSee('Panel Admin');
    }
}
