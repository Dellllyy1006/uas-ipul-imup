<?php

namespace Tests\Feature;

use App\Models\PointRedemption;
use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminWasteSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_submissions_route_is_protected_by_auth_and_role_middleware(): void
    {
        $this->get('/admin/submissions')->assertRedirect('/login');

        $peserta = User::factory()->peserta()->create();
        $this->actingAs($peserta)->get('/admin/submissions')->assertForbidden();
    }

    public function test_admin_sees_only_pending_submissions_on_pending_queue_page(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta1 = User::factory()->peserta()->create(['name' => 'Ani Lestari']);
        $peserta2 = User::factory()->peserta()->create(['name' => 'Dedi Pratama']);

        WasteSubmission::factory()->create([
            'user_id' => $peserta1->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 30,
            'status' => WasteSubmission::STATUS_PENDING,
            'notes' => 'Pending botol dari Ani',
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $peserta2->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'weight_grams' => 850,
            'status' => WasteSubmission::STATUS_PENDING,
            'notes' => 'Pending kaleng dari Dedi',
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $peserta1->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'points_earned' => 50,
            'status' => WasteSubmission::STATUS_APPROVED,
            'notes' => 'Sudah disetujui sebelumnya',
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $peserta2->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'weight_grams' => 200,
            'status' => WasteSubmission::STATUS_REJECTED,
            'notes' => 'Sudah ditolak sebelumnya',
        ]);

        $response = $this->actingAs($admin)->get('/admin/submissions');

        $response->assertOk();
        $response->assertSee('Daftar Setoran Masuk (Pending)');
        $response->assertSee('Total Pending: 2');
        $response->assertSee('Ani Lestari');
        $response->assertSee('30 pcs');
        $response->assertSee('Pending botol dari Ani');
        $response->assertSee('Dedi Pratama');
        $response->assertSee('850 gram');
        $response->assertSee('Pending kaleng dari Dedi');
        $response->assertDontSee('Sudah disetujui sebelumnya');
        $response->assertDontSee('Sudah ditolak sebelumnya');
    }

    public function test_admin_dashboard_shows_submission_summary_counts(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta1 = User::factory()->peserta()->create();
        $peserta2 = User::factory()->peserta()->create();

        // Pending submissions (must count toward pending, NOT toward collected totals)
        WasteSubmission::factory()->create([
            'user_id' => $peserta1->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 99,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);
        WasteSubmission::factory()->create([
            'user_id' => $peserta2->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'weight_grams' => 999,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        // Approved submissions (must count toward collected totals)
        WasteSubmission::factory()->create([
            'user_id' => $peserta1->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 45,
            'status' => WasteSubmission::STATUS_APPROVED,
        ]);
        WasteSubmission::factory()->create([
            'user_id' => $peserta2->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'weight_grams' => 1500,
            'status' => WasteSubmission::STATUS_APPROVED,
        ]);

        // Rejected submission (must NOT count toward collected totals or pending)
        WasteSubmission::factory()->create([
            'user_id' => $peserta1->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 50,
            'status' => WasteSubmission::STATUS_REJECTED,
        ]);

        // Pending point redemption (adds 1 to total pending)
        PointRedemption::factory()->create([
            'user_id' => $peserta1->id,
            'status' => PointRedemption::STATUS_PENDING,
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertOk();
        $response->assertSee('Total Peserta Terdaftar');
        $response->assertSee('Total Berat Kaleng Terkumpul');
        $response->assertSee('1,500 gram');
        $response->assertSee('Total Botol Terkumpul');
        $response->assertSee('45 pcs');
        $response->assertSee('Pengajuan Pending');
        $response->assertSee('2 setoran');
        $response->assertSee('1 penukaran poin');
        $response->assertSee('Lihat Setoran Masuk (2)');
        $response->assertViewHas('stats', function (array $stats): bool {
            return $stats['peserta'] === 2
                && $stats['total_kaleng_grams'] === 1500
                && $stats['total_botol_pcs'] === 45
                && $stats['total_pending'] === 3;
        });
    }

    public function test_admin_can_view_submission_detail_and_peserta_is_forbidden(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->peserta()->create();

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 20,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->get('/admin/submissions/' . $submission->id)->assertRedirect('/login');
        $this->actingAs($peserta)->get('/admin/submissions/' . $submission->id)->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/submissions/' . $submission->id)
            ->assertOk()
            ->assertSee('Detail & Grading Setoran #' . $submission->id)
            ->assertSee('Jumlah Botol Aktual (pcs)');
    }

    public function test_admin_can_assign_grade_and_adjust_actual_botol_quantity(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->peserta()->create();

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 20,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $response = $this->actingAs($admin)
            ->patch('/admin/submissions/' . $submission->id, [
                'grade' => 'A',
                'quantity' => 18,
                'notes' => '2 botol rusak dikeluarkan',
            ]);

        $response->assertRedirect('/admin/submissions/' . $submission->id);
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('waste_submissions', [
            'id' => $submission->id,
            'grade' => 'A',
            'quantity' => 18,
            'notes' => '2 botol rusak dikeluarkan',
        ]);
    }

    public function test_admin_can_assign_grade_and_adjust_actual_kaleng_weight_grams(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->peserta()->create();

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 500,
            'weight_kg' => 0.50,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $response = $this->actingAs($admin)
            ->patch('/admin/submissions/' . $submission->id, [
                'grade' => 'B',
                'weight_grams' => 625,
                'notes' => 'Ditimbang ulang',
            ]);

        $response->assertRedirect('/admin/submissions/' . $submission->id);

        $submission->refresh();
        $this->assertSame('B', $submission->grade);
        $this->assertSame(625, $submission->weight_grams);
        $this->assertSame('0.63', (string) $submission->weight_kg);
        $this->assertSame('Ditimbang ulang', $submission->notes);
    }

    public function test_admin_grading_validates_grade_and_blocks_non_pending_submissions(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->peserta()->create();

        $pending = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->from('/admin/submissions/' . $pending->id)
            ->patch('/admin/submissions/' . $pending->id, [
                'grade' => 'E',
                'quantity' => 0,
            ])
            ->assertRedirect('/admin/submissions/' . $pending->id)
            ->assertSessionHasErrors(['grade', 'quantity']);

        $approved = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'grade' => 'A',
            'status' => WasteSubmission::STATUS_APPROVED,
        ]);

        $this->actingAs($admin)
            ->from('/admin/submissions/' . $approved->id)
            ->patch('/admin/submissions/' . $approved->id, [
                'grade' => 'D',
                'quantity' => 5,
            ])
            ->assertRedirect('/admin/submissions/' . $approved->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('waste_submissions', [
            'id' => $approved->id,
            'grade' => 'A',
            'quantity' => 10,
        ]);
    }

    public function test_admin_can_approve_botol_submission_and_credit_peserta_points_atomically(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->peserta()->create(['points' => 40]);

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'status' => WasteSubmission::STATUS_PENDING,
            'points_earned' => 0,
        ]);

        $response = $this->actingAs($admin)
            ->post('/admin/submissions/' . $submission->id . '/approve', [
                'grade' => 'A',
                'quantity' => 12,
                'notes' => 'Bersih dan layak grade A',
            ]);

        $response->assertRedirect('/admin/submissions');
        $response->assertSessionHas('success');

        $submission->refresh();
        $peserta->refresh();

        // 12 pcs * 10 base * 1.5 (Grade A) = 180 points
        $this->assertSame(WasteSubmission::STATUS_APPROVED, $submission->status);
        $this->assertSame('A', $submission->grade);
        $this->assertSame(12, $submission->quantity);
        $this->assertSame(180, $submission->points_earned);
        $this->assertSame($admin->id, $submission->verified_by);
        $this->assertNotNull($submission->verified_at);
        $this->assertSame(220, $peserta->points);
    }

    public function test_admin_can_approve_already_graded_kaleng_submission_and_prevent_double_approval(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->peserta()->create(['points' => 10]);

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 1000,
            'weight_kg' => 1.00,
            'grade' => 'B',
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        // Approve using pre-saved grade & weight_grams
        $this->actingAs($admin)
            ->post('/admin/submissions/' . $submission->id . '/approve')
            ->assertRedirect('/admin/submissions')
            ->assertSessionHas('success');

        // 2 * 500g * 50 base * 1.2 (Grade B) = 120 points
        $peserta->refresh();
        $this->assertSame(130, $peserta->points);

        // Attempt second approval must fail without adding points again
        $this->actingAs($admin)
            ->post('/admin/submissions/' . $submission->id . '/approve')
            ->assertRedirect('/admin/submissions/' . $submission->id)
            ->assertSessionHas('error');

        $peserta->refresh();
        $this->assertSame(130, $peserta->points);
    }

    public function test_approve_requires_grade_before_approving(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->peserta()->create(['points' => 0]);

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 5,
            'grade' => null,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->from('/admin/submissions/' . $submission->id)
            ->post('/admin/submissions/' . $submission->id . '/approve')
            ->assertRedirect('/admin/submissions/' . $submission->id)
            ->assertSessionHasErrors('grade');

        $this->assertSame(WasteSubmission::STATUS_PENDING, $submission->fresh()->status);
        $this->assertSame(0, $peserta->fresh()->points);
    }

    public function test_admin_can_reject_submission_without_adding_points_and_peserta_cannot_approve_or_reject(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->peserta()->create(['points' => 25]);

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'weight_grams' => 500,
            'grade' => 'A',
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->actingAs($peserta)
            ->post('/admin/submissions/' . $submission->id . '/approve', ['grade' => 'A'])
            ->assertForbidden();
        $this->actingAs($peserta)
            ->post('/admin/submissions/' . $submission->id . '/reject')
            ->assertForbidden();

        $this->actingAs($admin)
            ->post('/admin/submissions/' . $submission->id . '/reject', [
                'notes' => 'Kaleng tercampur sampah non-logam',
            ])
            ->assertRedirect('/admin/submissions')
            ->assertSessionHas('success');

        $submission->refresh();
        $peserta->refresh();

        $this->assertSame(WasteSubmission::STATUS_REJECTED, $submission->status);
        $this->assertSame(0, $submission->points_earned);
        $this->assertSame($admin->id, $submission->verified_by);
        $this->assertNotNull($submission->verified_at);
        $this->assertSame(25, $peserta->points);

        // Attempting to reject again must fail cleanly without changing points
        $this->actingAs($admin)
            ->post('/admin/submissions/' . $submission->id . '/reject')
            ->assertRedirect('/admin/submissions/' . $submission->id)
            ->assertSessionHas('error');

        $this->assertSame(0, $submission->fresh()->points_earned);
        $this->assertSame(25, $peserta->fresh()->points);
    }

    public function test_admin_can_filter_submission_history_by_status(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->peserta()->create();

        WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'status' => WasteSubmission::STATUS_PENDING,
            'notes' => 'Setoran Pending Filter',
        ]);
        WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'status' => WasteSubmission::STATUS_APPROVED,
            'points_earned' => 150,
            'grade' => 'A',
            'notes' => 'Setoran Approved Filter',
        ]);
        WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'status' => WasteSubmission::STATUS_REJECTED,
            'points_earned' => 0,
            'notes' => 'Setoran Rejected Filter',
        ]);

        // Filter approved
        $this->actingAs($admin)->get('/admin/submissions?status=approved')
            ->assertOk()
            ->assertSee('Riwayat Setoran Disetujui (Approved)')
            ->assertSee('Setoran Approved Filter')
            ->assertDontSee('Setoran Pending Filter')
            ->assertDontSee('Setoran Rejected Filter');

        // Filter rejected
        $this->actingAs($admin)->get('/admin/submissions?status=rejected')
            ->assertOk()
            ->assertSee('Riwayat Setoran Ditolak (Rejected)')
            ->assertSee('Setoran Rejected Filter')
            ->assertDontSee('Setoran Pending Filter')
            ->assertDontSee('Setoran Approved Filter');

        // Filter all
        $this->actingAs($admin)->get('/admin/submissions?status=all')
            ->assertOk()
            ->assertSee('Riwayat Semua Setoran Limbah')
            ->assertSee('Setoran Pending Filter')
            ->assertSee('Setoran Approved Filter')
            ->assertSee('Setoran Rejected Filter');

        // Invalid filter falls back cleanly to pending
        $this->actingAs($admin)->get('/admin/submissions?status=invalid')
            ->assertOk()
            ->assertSee('Setoran Pending Filter')
            ->assertDontSee('Setoran Approved Filter');
    }
}
