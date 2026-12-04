<?php

namespace Tests\Feature\Admin;

use App\Models\Review;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminVariantTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function varian(array $ubah = []): Variant
    {
        return Variant::create($ubah + [
            'name' => 'Original',
            'slug' => 'original',
            'description' => 'Deskripsi contoh.',
            'price_s' => 8000,
            'price_m' => 12000,
            'price_l' => 16000,
            'status' => Variant::STATUS_AKTIF,
        ]);
    }

    private function data(array $ubah = []): array
    {
        return $ubah + [
            'name' => 'Matcha Latte',
            'description' => 'Deskripsi matcha.',
            'price_s' => 9000,
            'price_m' => 13000,
            'price_l' => 17000,
            'status' => Variant::STATUS_AKTIF,
        ];
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.varian.index'))->assertRedirect(route('login'));
    }

    public function test_user_biasa_ditolak_403(): void
    {
        $variant = $this->varian();
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.varian.index'))->assertForbidden();
        $this->get(route('admin.varian.create'))->assertForbidden();
        $this->post(route('admin.varian.store'), $this->data())->assertForbidden();
        $this->patch(route('admin.varian.update', $variant), $this->data())->assertForbidden();
        $this->delete(route('admin.varian.destroy', $variant))->assertForbidden();

        $this->assertDatabaseCount('variants', 1);
        $this->assertSame('Original', $variant->fresh()->name);
    }

    public function test_admin_melihat_dashboard(): void
    {
        $variant = $this->varian();
        $user = User::factory()->create();
        Review::create([
            'user_id' => $user->id,
            'variant_id' => $variant->id,
            'rating' => 5,
            'comment' => 'Enak sekali.',
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Ulasan terbaru');
    }

    public function test_admin_melihat_daftar_varian_termasuk_nonaktif(): void
    {
        $this->varian();
        $this->varian(['name' => 'Tea', 'slug' => 'tea', 'status' => Variant::STATUS_NONAKTIF]);

        $this->actingAs($this->admin())
            ->get(route('admin.varian.index'))
            ->assertOk()
            ->assertSee('Original')
            ->assertSee('Tea');
    }

    public function test_admin_menambah_varian(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.varian.store'), $this->data())
            ->assertRedirect(route('admin.varian.index'));

        $this->assertDatabaseHas('variants', [
            'name' => 'Matcha Latte',
            'slug' => 'matcha-latte',
            'price_s' => 9000,
            'status' => Variant::STATUS_AKTIF,
        ]);
    }

    public function test_harga_boleh_kosong(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.varian.store'), $this->data(['price_s' => '', 'price_m' => '', 'price_l' => '']))
            ->assertSessionHasNoErrors();

        $variant = Variant::where('slug', 'matcha-latte')->firstOrFail();
        $this->assertNull($variant->price_s);
        $this->assertSame('Belum tersedia', $variant->hargaLabel('s'));
    }

    public function test_admin_menambah_varian_dengan_gambar(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.varian.store'), $this->data(['image' => UploadedFile::fake()->image('es.jpg', 600, 400)]))
            ->assertRedirect(route('admin.varian.index'));

        $variant = Variant::where('slug', 'matcha-latte')->firstOrFail();
        $this->assertNotNull($variant->image);
        Storage::disk('public')->assertExists($variant->image);
    }

    public function test_validasi_tambah_varian(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->post(route('admin.varian.store'), $this->data(['name' => '']))->assertSessionHasErrors('name');
        $this->post(route('admin.varian.store'), $this->data(['description' => '']))->assertSessionHasErrors('description');
        $this->post(route('admin.varian.store'), $this->data(['price_s' => -1]))->assertSessionHasErrors('price_s');
        $this->post(route('admin.varian.store'), $this->data(['price_m' => 'abc']))->assertSessionHasErrors('price_m');
        $this->post(route('admin.varian.store'), $this->data(['status' => 'rusak']))->assertSessionHasErrors('status');
        $this->post(route('admin.varian.store'), $this->data(['image' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')]))->assertSessionHasErrors('image');
        $this->post(route('admin.varian.store'), $this->data(['image' => UploadedFile::fake()->image('b.jpg')->size(3000)]))->assertSessionHasErrors('image');

        $this->assertDatabaseCount('variants', 0);
    }

    public function test_nama_dan_slug_harus_unik(): void
    {
        $this->varian();
        $this->actingAs($this->admin());

        $this->post(route('admin.varian.store'), $this->data(['name' => 'Original']))->assertSessionHasErrors('name');
        $this->post(route('admin.varian.store'), $this->data(['name' => 'ORIGINAL']))->assertSessionHasErrors('slug');

        $this->assertDatabaseCount('variants', 1);
    }

    public function test_admin_mengubah_varian_dan_slug(): void
    {
        $variant = $this->varian();

        $this->actingAs($this->admin())
            ->patch(route('admin.varian.update', $variant), $this->data(['name' => 'Original Baru']))
            ->assertRedirect(route('admin.varian.index'));

        $this->assertDatabaseHas('variants', ['id' => $variant->id, 'name' => 'Original Baru', 'slug' => 'original-baru']);
    }

    public function test_ubah_varian_dengan_nama_sendiri_tidak_bentrok(): void
    {
        $variant = $this->varian();

        $this->actingAs($this->admin())
            ->patch(route('admin.varian.update', $variant), $this->data(['name' => 'Original', 'price_s' => 9500]))
            ->assertSessionHasNoErrors();

        $this->assertSame(9500, $variant->fresh()->price_s);
    }

    public function test_ganti_gambar_menghapus_gambar_lama(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('varian/lama.jpg', 'isi');
        $variant = $this->varian(['image' => 'varian/lama.jpg']);

        $this->actingAs($this->admin())
            ->patch(route('admin.varian.update', $variant), $this->data([
                'name' => 'Original',
                'image' => UploadedFile::fake()->image('baru.jpg'),
            ]))
            ->assertRedirect(route('admin.varian.index'));

        Storage::disk('public')->assertMissing('varian/lama.jpg');
        $baru = $variant->fresh()->image;
        $this->assertNotSame('varian/lama.jpg', $baru);
        Storage::disk('public')->assertExists($baru);
    }

    public function test_admin_menghapus_varian_beserta_gambar_dan_ulasan(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('varian/lama.jpg', 'isi');
        $variant = $this->varian(['image' => 'varian/lama.jpg']);
        Review::create([
            'user_id' => User::factory()->create()->id,
            'variant_id' => $variant->id,
            'rating' => 4,
            'comment' => 'Lumayan enak.',
        ]);

        $this->actingAs($this->admin())
            ->delete(route('admin.varian.destroy', $variant))
            ->assertRedirect(route('admin.varian.index'));

        $this->assertDatabaseMissing('variants', ['id' => $variant->id]);
        $this->assertDatabaseCount('reviews', 0);
        Storage::disk('public')->assertMissing('varian/lama.jpg');
    }

    public function test_varian_nonaktif_tidak_tampil_publik(): void
    {
        $variant = $this->varian();

        $this->actingAs($this->admin())
            ->patch(route('admin.varian.update', $variant), $this->data(['name' => 'Original', 'status' => Variant::STATUS_NONAKTIF]))
            ->assertRedirect(route('admin.varian.index'));

        $this->get(route('varian.show', 'original'))->assertNotFound();
    }
}
