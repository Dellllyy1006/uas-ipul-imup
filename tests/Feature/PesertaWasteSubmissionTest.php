<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PesertaWasteSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_can_view_dynamic_submission_form(): void
    {
        $peserta = User::factory()->peserta()->create();

        $response = $this->actingAs($peserta)->get('/peserta/submissions/create');

        $response->assertOk();
        $response->assertSee('Input Setoran Limbah');
        $response->assertSee('Jumlah (pcs)');
        $response->assertSee('Estimasi Berat (gram)');
        $response->assertSee('toggleDynamicFields', false);
    }

    public function test_non_peserta_cannot_access_peserta_submission_routes(): void
    {
        $this->get('/peserta/submissions/create')->assertRedirect('/login');
        $this->post('/peserta/submissions', [])->assertRedirect('/login');

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/peserta/submissions')->assertForbidden();
        $this->actingAs($admin)->get('/peserta/submissions/create')->assertForbidden();
        $this->actingAs($admin)->post('/peserta/submissions', [])->assertForbidden();
    }

    public function test_peserta_can_submit_botol_with_quantity_pcs(): void
    {
        $peserta = User::factory()->peserta()->create();

        $response = $this->actingAs($peserta)->post('/peserta/submissions', [
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 25,
            'notes' => 'Botol plastik bersih',
        ]);

        $response->assertRedirect('/peserta/submissions');

        $this->assertDatabaseHas('waste_submissions', [
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 25,
            'weight_grams' => null,
            'points_earned' => 0,
            'status' => WasteSubmission::STATUS_PENDING,
            'notes' => 'Botol plastik bersih',
        ]);
    }

    public function test_peserta_can_submit_kaleng_with_weight_grams(): void
    {
        $peserta = User::factory()->peserta()->create();

        $response = $this->actingAs($peserta)->post('/peserta/submissions', [
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'weight_grams' => 750,
            'notes' => 'Kaleng minuman pipih',
        ]);

        $response->assertRedirect('/peserta/submissions');

        $submission = WasteSubmission::where('user_id', $peserta->id)->first();
        $this->assertNotNull($submission);
        $this->assertSame(WasteSubmission::TYPE_KALENG, $submission->waste_type);
        $this->assertNull($submission->quantity);
        $this->assertSame(750, $submission->weight_grams);
        $this->assertSame('0.75', (string) $submission->weight_kg);
        $this->assertSame(0, $submission->points_earned);
        $this->assertSame(WasteSubmission::STATUS_PENDING, $submission->status);
    }

    public function test_new_submission_always_forces_pending_status_and_zero_points(): void
    {
        $peserta = User::factory()->peserta()->create();

        $this->actingAs($peserta)->post('/peserta/submissions', [
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'status' => WasteSubmission::STATUS_APPROVED,
            'points_earned' => 9999,
        ])->assertRedirect('/peserta/submissions');

        $this->assertDatabaseHas('waste_submissions', [
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'status' => WasteSubmission::STATUS_PENDING,
            'points_earned' => 0,
        ]);
    }

    public function test_validation_requires_matching_input_for_botol_and_kaleng(): void
    {
        $peserta = User::factory()->peserta()->create();

        $this->actingAs($peserta)
            ->from('/peserta/submissions/create')
            ->post('/peserta/submissions', [
                'waste_type' => WasteSubmission::TYPE_BOTOL,
            ])
            ->assertRedirect('/peserta/submissions/create')
            ->assertSessionHasErrors('quantity');

        $this->actingAs($peserta)
            ->from('/peserta/submissions/create')
            ->post('/peserta/submissions', [
                'waste_type' => WasteSubmission::TYPE_KALENG,
            ])
            ->assertRedirect('/peserta/submissions/create')
            ->assertSessionHasErrors('weight_grams');
    }

    public function test_peserta_only_sees_own_submissions_in_history(): void
    {
        $pesertaA = User::factory()->peserta()->create();
        $pesertaB = User::factory()->peserta()->create();

        WasteSubmission::factory()->create([
            'user_id' => $pesertaA->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 12,
            'notes' => 'Milik Peserta A',
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $pesertaB->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'weight_grams' => 999,
            'notes' => 'Milik Peserta B',
        ]);

        $responseA = $this->actingAs($pesertaA)->get('/peserta/submissions?user_id='.$pesertaB->id);

        $responseA->assertOk();
        $responseA->assertSee('Milik Peserta A');
        $responseA->assertDontSee('Milik Peserta B');

        $responseB = $this->actingAs($pesertaB)->get('/peserta/submissions');

        $responseB->assertOk();
        $responseB->assertSee('Milik Peserta B');
        $responseB->assertDontSee('Milik Peserta A');

        $this->actingAs($pesertaA)->get('/peserta/dashboard')
            ->assertOk()
            ->assertDontSee('999 gram');
    }
}
