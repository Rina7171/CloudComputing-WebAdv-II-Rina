<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\LenderProfile;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LoanPackage>
 */
class LoanPackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'lender_id' => LenderProfile::factory(),
            'amount' => $this->faker->randomFloat(2, 1000, 100000),
            'interest_rate' => $this->faker->randomFloat(2, 3, 15),
            'duration' => $this->faker->randomElement([6, 12, 24, 36, 48]),
            'name' => $this->faker->randomElement([
                'Personal Loan',
                'Home Loan',
                'Auto Loan',
                'Business Expansion',
                'Education Loan',
                'Wedding Expenses',
                'Medical Expenses',
                'Debt Consolidation'
            ]),
            'description' => $this->faker->paragraph(),
        ];
    }
}
