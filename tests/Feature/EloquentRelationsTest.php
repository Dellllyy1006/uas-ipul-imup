<?php

namespace Tests\Feature;

use App\Models\PointRedemption;
use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EloquentRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_required_tables_and_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('users', [
            'id', 'name', 'email', 'role', 'points', 'password',
        ]));

        $this->assertTrue(Schema::hasColumns('waste_submissions', [
            'id', 'user_id', 'waste_type', 'quantity', 'weight_grams', 'weight_kg',
            'grade', 'points_earned', 'status', 'verified_by', 'verified_at', 'notes',
        ]));

        $this->assertTrue(Schema::hasColumns('point_redemptions', [
            'id', 'user_id', 'reward_name', 'points_spent', 'rupiah_amount',
            'status', 'processed_by', 'processed_at', 'notes',
        ]));
    }

    public function test_user_has_many_waste_submissions_and_submission_belongs_to_user(): void
    {
        $peserta = User::factory()->peserta()->create();
        $admin = User::factory()->admin()->create();

        $botol = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'points_earned' => 50,
            'status' => WasteSubmission::STATUS_APPROVED,
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        $kaleng = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => 5,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->assertCount(2, $peserta->wasteSubmissions);
        $this->assertTrue($peserta->wasteSubmissions->contains($botol));
        $this->assertTrue($peserta->wasteSubmissions->contains($kaleng));

        $this->assertTrue($botol->user->is($peserta));
        $this->assertTrue($botol->verifier->is($admin));
        $this->assertCount(1, $admin->verifiedWasteSubmissions);
    }

    public function test_user_has_many_point_redemptions_and_redemption_belongs_to_user(): void
    {
        $peserta = User::factory()->peserta()->create(['points' => 500]);
        $admin = User::factory()->admin()->create();

        $redemption = PointRedemption::factory()->create([
            'user_id' => $peserta->id,
            'reward_name' => 'Tumbler Ramah Lingkungan',
            'points_spent' => 200,
            'status' => PointRedemption::STATUS_APPROVED,
            'processed_by' => $admin->id,
            'processed_at' => now(),
        ]);

        $this->assertCount(1, $peserta->pointRedemptions);
        $this->assertTrue($peserta->pointRedemptions->first()->is($redemption));

        $this->assertTrue($redemption->user->is($peserta));
        $this->assertTrue($redemption->processor->is($admin));
        $this->assertCount(1, $admin->processedPointRedemptions);
    }
}
