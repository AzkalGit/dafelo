<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Variant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminVariantKonfirmasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_konfirmasi_hapus_varian_memakai_teks_statis(): void
    {
        $admin = User::factory()->admin()->create();

        Variant::create([
            'name' => 'Rasa "Spesial" O\'Brien',
            'slug' => 'rasa-spesial-obrien',
            'description' => 'Contoh deskripsi.',
            'status' => Variant::STATUS_AKTIF,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.varian.index'));

        $response->assertOk();
        $response->assertSee("onsubmit=\"return confirm('Hapus varian ini beserta semua ulasannya?')\"", false);
        $response->assertDontSee('Hapus varian Rasa', false);
    }
}
