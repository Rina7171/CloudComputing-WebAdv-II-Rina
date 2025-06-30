<?php

namespace Database\Factories;

use App\Models\Loan;
use App\Models\LoanPayment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class LoanPaymentFactory extends Factory
{
    protected $model = LoanPayment::class;

    public function definition()
    {
        $loan = Loan::factory()->create();
        $amount = $loan->amount / $loan->duration;
        $interest = $amount * ($loan->interest_rate / 100);
        $dueDate = Carbon::now()->addDays(rand(1, 30));

        return [
            'loan_id' => $loan->id,
            'amount' => $amount + $interest,
            'principal' => $amount,
            'interest' => $interest,
            'due_date' => $dueDate,
            'payment_date' => $this->faker->randomElement([null, $dueDate->copy()->subDays(rand(1, 5))]),
            'status' => $this->faker->randomElement(['pending', 'paid', 'late', 'missed']),
        ];
    }

    public function paid()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'paid',
                'payment_date' => Carbon::parse($attributes['due_date'])->subDays(rand(0, 5)),
            ];
        });
    }

    public function pending()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'pending',
                'payment_date' => null,
            ];
        });
    }
}
