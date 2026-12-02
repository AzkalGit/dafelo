<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_tampil_untuk_tamu_dengan_tautan_masuk_dan_daftar(): void
    {
        $respons = $this->get('/');

        $respons->assertOk();
        $respons->assertSee('Dafélo');
        $respons->assertSee('Masuk');
        $respons->assertSee('Daftar');
        $respons->assertDontSee('Keluar');
    }

    public function test_navbar_menampilkan_nama_dan_keluar_untuk_pengguna_login(): void
    {
        $user = User::factory()->create(['name' => 'Budi Uji']);

        $respons = $this->actingAs($user)->get('/');

        $respons->assertOk();
        $respons->assertSee('Budi Uji');
        $respons->assertSee('Keluar');
        $respons->assertDontSee('Masuk');
    }

    public function test_footer_tampil_di_beranda(): void
    {
        $this->get('/')->assertOk()->assertSee('Tugas UAS Pemrograman Berbasis Web');
    }
}
