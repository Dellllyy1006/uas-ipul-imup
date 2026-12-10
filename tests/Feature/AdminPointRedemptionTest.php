<?php

namespace Tests\Feature;

use App\Models\PointRedemption;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPointRedemptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_redemption_routes_are_protected_by_auth_and_role_middleware(): void
    {
        $redemption = PointRedemption::factory()->create();

        $this->get('/admin/redemptions')->assertRedirect('/login');
        $this->post('/admin/redemptions/' . $redemption->id . '/complete')->assertRedirect('/login');
        $this->post('/admin/redemptions/' . $redemption->id . '/reject')->assertRedirect('/login');

        $peserta = User::factory()->peserta()->create();
        $this->actingAs($peserta)->get('/admin/redemptions')->assertForbidden();
        $this->actingAs($peserta)->post('/admin/redemptions/' . $redemption->id . '/complete')->assertForbidden();
        $this->actingAs($peserta)->post('/admin/redemptions/' . $redemption->id . '/reject')->assertForbidden();
    }

    public function test_admin_can_view_and_filter_point_redemptions(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->peserta()->create(['name' => 'Rina Kartika']);

        PointRedemption::factory()->create([
            'user_id' => $peserta->id,
            'points_spent' => 20,
            'rupiah_amount' => 2000,
            'status' => PointRedemption::STATUS_PENDING,
            'notes' => 'Menunggu transfer',
        ]);

        PointRedemption::factory()->create([
            'user_id' => $peserta->id,
            'points_spent' => 50,
            'rupiah_amount' => 5000,
            'status' => PointRedemption::STATUS_COMPLETED,
            'notes' => 'Sudah cair',
        ]);

        $this->actingAs($admin)->get('/admin/redemptions')
            ->assertOk()
            ->assertSee('Kelola Penukaran Poin')
            ->assertSee('Rina Kartika')
            ->assertSee('Menunggu transfer')
            ->assertSee('Sudah cair');

        $this->actingAs($admin)->get('/admin/redemptions?status=pending')
            ->assertOk()
            ->assertSee('Menunggu transfer')
            ->assertDontSee('Sudah cair');
    }

    public function test_admin_can_complete_pending_redemption_without_changing_deducted_balance(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->peserta()->create(['points' => 70]);

        $redemption = PointRedemption::factory()->create([
            'user_id' => $peserta->id,
            'points_spent' => 30,
            'rupiah_amount' => 3000,
            'status' => PointRedemption::STATUS_PENDING,
        ]);

        $response = $this->actingAs($admin)
            ->post('/admin/redemptions/' . $redemption->id . '/complete');

        $response->assertRedirect('/admin/redemptions');
        $response->assertSessionHas('success');

        $redemption->refresh();
        $this->assertSame(PointRedemption::STATUS_COMPLETED, $redemption->status);
        $this->assertSame($admin->id, $redemption->processed_by);
        $this->assertNotNull($redemption->processed_at);
        $this->assertSame(70, $peserta->fresh()->points);
    }

    public function test_admin_rejecting_redemption_automatically_refunds_points_to_peserta(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->peserta()->create(['points' => 100]);

        // Peserta submits redemption for 40 points -> balance immediately drops to 60
        $this->actingAs($peserta)->post('/peserta/redemptions', [
            'points_spent' => 40,
            'reward_name' => 'Transfer Bank',
            'notes' => 'BCA 123456',
        ])->assertRedirect('/peserta/redemptions');

        $this->assertSame(60, $peserta->fresh()->points);

        $redemption = PointRedemption::where('user_id', $peserta->id)->firstOrFail();

        // Admin rejects -> 40 points must be refunded automatically back to 100
        $response = $this->actingAs($admin)
            ->post('/admin/redemptions/' . $redemption->id . '/reject', [
                'notes' => 'Nomor rekening tidak valid',
            ]);

        $response->assertRedirect('/admin/redemptions');
        $response->assertSessionHas('success');

        $redemption->refresh();
        $peserta->refresh();

        $this->assertSame(PointRedemption::STATUS_REJECTED, $redemption->status);
        $this->assertSame($admin->id, $redemption->processed_by);
        $this->assertNotNull($redemption->processed_at);
        $this->assertSame('Nomor rekening tidak valid', $redemption->notes);
        $this->assertSame(100, $peserta->points);

        // Re-rejecting or completing again must fail without double refunding
        $this->actingAs($admin)
            ->post('/admin/redemptions/' . $redemption->id . '/reject')
            ->assertRedirect('/admin/redemptions')
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->post('/admin/redemptions/' . $redemption->id . '/complete')
            ->assertRedirect('/admin/redemptions')
            ->assertSessionHas('error');

        $this->assertSame(100, $peserta->fresh()->points);
    }
}
