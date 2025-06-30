<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Loan;
use App\Models\LoanRequest;
use App\Models\BorrowerProfile;
use App\Models\LenderProfile;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Loan>
 */
class LoanFactory extends Factory
{
    protected $model = Loan::class;

    public function definition()
    {
        $startDate = Carbon::now()->subDays(rand(1, 90));
        $duration = $this->faker->randomElement([6, 12, 24, 36]);
        $endDate = (clone $startDate)->addMonths($duration);

        return [
            'loan_request_id' => LoanRequest::factory()->state(['status' => 'approved']),
            'borrower_profile_id' => BorrowerProfile::factory(),
            'lender_profile_id' => LenderProfile::factory(),
            'loan_name' => $this->faker->randomElement(['Car Loan', 'Home Renovation', 'Business Expansion', 'Education', 'Medical Expenses']),
            'amount' => $this->faker->numberBetween(1000, 50000),
            'interest_rate' => $this->faker->randomFloat(2, 3, 15),
            'duration' => $duration,
            'payment_frequency' => $this->faker->randomElement(['weekly', 'biweekly', 'monthly']),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $this->faker->randomElement(['active', 'completed', 'defaulted']),
        ];
    }
}
