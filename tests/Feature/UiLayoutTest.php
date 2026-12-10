<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_uses_admin_layout_and_displays_flash_messages(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->withSession(['success' => 'Data admin berhasil diperbarui.'])
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Admin Limbah Organik')
            ->assertSee('Panel Administrasi')
            ->assertSee('Data admin berhasil diperbarui.');

        $this->actingAs($admin)
            ->withSession(['error' => 'Aksi admin gagal diproses.'])
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Terjadi Kesalahan')
            ->assertSee('Aksi admin gagal diproses.');
    }

    public function test_peserta_pages_use_peserta_layout_and_display_flash_messages(): void
    {
        $peserta = User::factory()->peserta()->create();

        $this->actingAs($peserta)
            ->withSession(['status' => 'Setoran berhasil dicatat.'])
            ->get('/peserta/dashboard')
            ->assertOk()
            ->assertSee('Portal Peserta')
            ->assertSee('Setoran berhasil dicatat.');

        $this->actingAs($peserta)
            ->withSession(['error' => 'Setoran gagal disimpan.'])
            ->get('/peserta/submissions')
            ->assertOk()
            ->assertSee('Portal Peserta')
            ->assertSee('Terjadi Kesalahan')
            ->assertSee('Setoran gagal disimpan.');
    }
}
