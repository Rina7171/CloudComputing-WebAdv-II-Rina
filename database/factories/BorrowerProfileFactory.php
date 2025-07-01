<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BorrowerProfile>
 */
class BorrowerProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->borrower()->create()->id,
            'occupation' => $this->faker->jobTitle(),
            'salary_range' => $this->faker->randomElement(['$1k-$3k', '$3k-$5k', '$5k-$10k', 'Above $10k']),
            'phone_number' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'telegram' => $this->faker->userName(),
            'id_card' => 'id_cards/default.jpg',
            'bank_statement' => 'bank_statements/default.pdf',
            'facebook' => $this->faker->url(),
            'profile_pic' => null,
        ];
    }
}
