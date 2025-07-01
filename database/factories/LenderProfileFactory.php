<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LenderProfile>
 */
class LenderProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->lender()->create()->id,
            'occupation' => $this->faker->jobTitle(),
            'salary_range' => $this->faker->randomElement(['$1k-$3k', '$3k-$5k', '$5k-$10k', 'Above $10k']),
            'address' => $this->faker->address(),
            'phone_number' => $this->faker->phoneNumber(),
            'id_card' => 'id_cards/default.jpg',
            'profile_pic' => null,
        ];
    }
}
