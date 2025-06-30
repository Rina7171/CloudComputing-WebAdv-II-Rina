<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\BorrowerProfile;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LoanRequest>
 */
class LoanRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'borrower_profile_id' => BorrowerProfile::factory(),
            'loan_name' => $this->faker->word(),
            'amount' => $this->faker->randomFloat(2, 1000, 100000),
            'interest_rate' => $this->faker->randomFloat(2, 1, 10),
            'duration' => $this->faker->numberBetween(1, 12),
            'purpose' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
        ];
    }
}
