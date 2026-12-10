<?php

namespace Tests\Feature;

use App\Models\PointRedemption;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PesertaPointRedemptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_redemption_routes_are_protected_by_auth_and_role_middleware(): void
    {
        $this->get('/peserta/redemptions')->assertRedirect('/login');
        $this->post('/peserta/redemptions', [])->assertRedirect('/login');

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/peserta/redemptions')->assertForbidden();
        $this->actingAs($admin)->post('/peserta/redemptions', [])->assertForbidden();
    }

    public function test_peserta_can_view_point_redemption_page_with_rupiah_calculator(): void
    {
        $peserta = User::factory()->peserta()->create(['points' => 120]);

        $response = $this->actingAs($peserta)->get('/peserta/redemptions');

        $response->assertOk();
        $response->assertSee('Tukar Poin ke Rupiah');
        $response->assertSee('10 Poin = Rp 1.000');
        $response->assertSee('Setara Rp 12.000');
        $response->assertSee('updateCalculation', false);
    }

    public function test_peserta_can_redeem_points_and_balance_is_deducted_immediately(): void
    {
        $peserta = User::factory()->peserta()->create(['points' => 100]);

        $response = $this->actingAs($peserta)->post('/peserta/redemptions', [
            'points_spent' => 30,
            'reward_name' => 'E-Wallet (DANA / OVO / GoPay)',
            'notes' => 'DANA 081234567890',
        ]);

        $response->assertRedirect('/peserta/redemptions');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('point_redemptions', [
            'user_id' => $peserta->id,
            'points_spent' => 30,
            'rupiah_amount' => 3000,
            'reward_name' => 'E-Wallet (DANA / OVO / GoPay)',
            'status' => PointRedemption::STATUS_PENDING,
            'notes' => 'DANA 081234567890',
        ]);

        $this->assertSame(70, $peserta->fresh()->points);
    }

    public function test_redemption_rejects_below_minimum_and_non_multiples_of_ten(): void
    {
        $peserta = User::factory()->peserta()->create(['points' => 100]);

        $this->actingAs($peserta)
            ->from('/peserta/redemptions')
            ->post('/peserta/redemptions', ['points_spent' => 5])
            ->assertRedirect('/peserta/redemptions')
            ->assertSessionHasErrors('points_spent');

        $this->actingAs($peserta)
            ->from('/peserta/redemptions')
            ->post('/peserta/redemptions', ['points_spent' => 25])
            ->assertRedirect('/peserta/redemptions')
            ->assertSessionHasErrors('points_spent');

        $this->assertSame(100, $peserta->fresh()->points);
        $this->assertSame(0, PointRedemption::count());
    }

    public function test_redemption_rejects_when_points_exceed_user_balance(): void
    {
        $peserta = User::factory()->peserta()->create(['points' => 40]);

        $this->actingAs($peserta)
            ->from('/peserta/redemptions')
            ->post('/peserta/redemptions', ['points_spent' => 50])
            ->assertRedirect('/peserta/redemptions')
            ->assertSessionHasErrors('points_spent');

        $this->assertSame(40, $peserta->fresh()->points);
        $this->assertSame(0, PointRedemption::count());
    }

    public function test_peserta_only_sees_own_redemption_history(): void
    {
        $pesertaA = User::factory()->peserta()->create(['points' => 50]);
        $pesertaB = User::factory()->peserta()->create(['points' => 50]);

        PointRedemption::factory()->create([
            'user_id' => $pesertaA->id,
            'points_spent' => 20,
            'rupiah_amount' => 2000,
            'notes' => 'Penukaran milik A',
        ]);

        PointRedemption::factory()->create([
            'user_id' => $pesertaB->id,
            'points_spent' => 30,
            'rupiah_amount' => 3000,
            'notes' => 'Penukaran milik B',
        ]);

        $response = $this->actingAs($pesertaA)->get('/peserta/redemptions');

        $response->assertOk();
        $response->assertSee('Penukaran milik A');
        $response->assertDontSee('Penukaran milik B');
    }
}
