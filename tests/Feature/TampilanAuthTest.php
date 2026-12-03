<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TampilanAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_masuk_memakai_tema_dafelo_tanpa_akun_demo(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('css/auth.css', false);
        $response->assertSee('Masuk');
        $response->assertSee('Kata sandi');
        $response->assertDontSee('admin@dafelo.test');
    }

    public function test_halaman_daftar_memakai_tema_dafelo(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
        $response->assertSee('css/auth.css', false);
        $response->assertSee('Buat Akun');
        $response->assertSee('Ulangi kata sandi');
    }

    public function test_rute_dashboard_sudah_dihapus(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertNotFound();
    }

    public function test_admin_yang_masuk_diarahkan_ke_beranda(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('home', absolute: false));
    }

    public function test_user_yang_sudah_masuk_tidak_bisa_membuka_halaman_masuk(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/login')->assertRedirect(route('home'));
    }
}
