<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\WasteSubmission>
 */
class WasteSubmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement([WasteSubmission::TYPE_BOTOL, WasteSubmission::TYPE_KALENG]);
        $weightGrams = $type === WasteSubmission::TYPE_KALENG ? fake()->numberBetween(100, 5000) : null;

        return [
            'user_id' => User::factory()->peserta(),
            'waste_type' => $type,
            'quantity' => $type === WasteSubmission::TYPE_BOTOL ? fake()->numberBetween(1, 50) : null,
            'weight_grams' => $weightGrams,
            'weight_kg' => $weightGrams !== null ? round($weightGrams / 1000, 2) : null,
            'points_earned' => 0,
            'status' => WasteSubmission::STATUS_PENDING,
            'verified_by' => null,
            'verified_at' => null,
            'notes' => null,
        ];
    }
}
