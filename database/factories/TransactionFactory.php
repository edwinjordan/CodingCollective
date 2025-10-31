<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Enums\TransactionStatus;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Menu>
 */
class TransactionFactory extends Factory
{
     /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->words(2, true);
        
        return [
            'user_id' => \App\Models\User::factory(),
            'status' => fake()->randomElement(['pending', 'completed', 'failed']),
            'amount' => $this->faker->numberBetween(1000, 100000)
        ];
    }
}