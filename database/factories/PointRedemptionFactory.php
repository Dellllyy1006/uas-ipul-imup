<?php

namespace Database\Factories;

use App\Models\PointRedemption;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PointRedemption>
 */
class PointRedemptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $points = fake()->numberBetween(1, 30) * PointRedemption::POINT_STEP;

        return [
            'user_id' => User::factory()->peserta(),
            'reward_name' => fake()->randomElement(['Tunai', 'Transfer Bank', 'E-Wallet']),
            'points_spent' => $points,
            'rupiah_amount' => PointRedemption::calculateRupiah($points),
            'status' => PointRedemption::STATUS_PENDING,
            'processed_by' => null,
            'processed_at' => null,
            'notes' => null,
        ];
    }
}
