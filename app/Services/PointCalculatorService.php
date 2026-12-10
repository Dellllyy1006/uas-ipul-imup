<?php

namespace App\Services;

use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PointCalculatorService
{
    public const BOTOL_BASE_POINTS_PER_PCS = 10;

    public const KALENG_UNIT_GRAMS = 500;

    public const KALENG_BASE_POINTS_PER_500G = 50;

    /**
     * Grade multipliers for waste quality (A, B, C, D).
     *
     * @var array<string, float>
     */
    public const GRADE_MULTIPLIERS = [
        'A' => 1.5,
        'B' => 1.2,
        'C' => 1.0,
        'D' => 0.5,
    ];

    /**
     * Calculate automatic points for a waste submission.
     *
     * Rules:
     * - Botol: calculated per pcs (quantity * base * grade multiplier)
     * - Kaleng: calculated per 500 grams (intdiv(weight_grams, 500) * base * grade multiplier)
     */
    public function calculate(WasteSubmission $submission): int
    {
        $grade = $submission->grade ?? 'C';
        $multiplier = self::GRADE_MULTIPLIERS[$grade] ?? self::GRADE_MULTIPLIERS['C'];

        if ($submission->waste_type === WasteSubmission::TYPE_BOTOL) {
            $quantity = max(0, (int) $submission->quantity);

            return (int) round($quantity * self::BOTOL_BASE_POINTS_PER_PCS * $multiplier);
        }

        if ($submission->waste_type === WasteSubmission::TYPE_KALENG) {
            $weightGrams = max(0, (int) $submission->weight_grams);
            $units = intdiv($weightGrams, self::KALENG_UNIT_GRAMS);

            return (int) round($units * self::KALENG_BASE_POINTS_PER_500G * $multiplier);
        }

        throw new InvalidArgumentException("Jenis limbah tidak dikenal: {$submission->waste_type}");
    }

    /**
     * Approve a pending waste submission, compute points, and credit the participant's balance atomically.
     */
    public function approve(WasteSubmission $submission, User $verifier, array $attributes = []): WasteSubmission
    {
        return DB::transaction(function () use ($submission, $verifier, $attributes): WasteSubmission {
            /** @var WasteSubmission $lockedSubmission */
            $lockedSubmission = WasteSubmission::whereKey($submission->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSubmission->status !== WasteSubmission::STATUS_PENDING) {
                throw new InvalidArgumentException('Setoran sudah diverifikasi sebelumnya.');
            }

            if (array_key_exists('grade', $attributes) && $attributes['grade'] !== null) {
                $lockedSubmission->grade = $attributes['grade'];
            }

            if (! in_array($lockedSubmission->grade, WasteSubmission::GRADES, true)) {
                throw new InvalidArgumentException('Grade (A, B, C, atau D) wajib ditentukan sebelum menyetujui setoran.');
            }

            if ($lockedSubmission->waste_type === WasteSubmission::TYPE_BOTOL && isset($attributes['quantity'])) {
                $lockedSubmission->quantity = (int) $attributes['quantity'];
            }

            if ($lockedSubmission->waste_type === WasteSubmission::TYPE_KALENG && isset($attributes['weight_grams'])) {
                $actualGrams = (int) $attributes['weight_grams'];
                $lockedSubmission->weight_grams = $actualGrams;
                $lockedSubmission->weight_kg = round($actualGrams / 1000, 2);
            }

            if (array_key_exists('notes', $attributes) && $attributes['notes'] !== null) {
                $lockedSubmission->notes = $attributes['notes'];
            }

            $points = $this->calculate($lockedSubmission);

            $lockedSubmission->points_earned = $points;
            $lockedSubmission->status = WasteSubmission::STATUS_APPROVED;
            $lockedSubmission->verified_by = $verifier->id;
            $lockedSubmission->verified_at = now();
            $lockedSubmission->save();

            /** @var User $peserta */
            $peserta = User::whereKey($lockedSubmission->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($points > 0) {
                $peserta->increment('points', $points);
            }

            return $lockedSubmission->fresh(['user', 'verifier']);
        });
    }

    /**
     * Reject a pending waste submission without awarding points.
     */
    public function reject(WasteSubmission $submission, User $verifier, ?string $notes = null): WasteSubmission
    {
        return DB::transaction(function () use ($submission, $verifier, $notes): WasteSubmission {
            /** @var WasteSubmission $lockedSubmission */
            $lockedSubmission = WasteSubmission::whereKey($submission->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSubmission->status !== WasteSubmission::STATUS_PENDING) {
                throw new InvalidArgumentException('Setoran sudah diverifikasi sebelumnya.');
            }

            $lockedSubmission->points_earned = 0;
            $lockedSubmission->status = WasteSubmission::STATUS_REJECTED;
            $lockedSubmission->verified_by = $verifier->id;
            $lockedSubmission->verified_at = now();

            if ($notes !== null && $notes !== '') {
                $lockedSubmission->notes = $notes;
            }

            $lockedSubmission->save();

            return $lockedSubmission->fresh(['user', 'verifier']);
        });
    }
}
