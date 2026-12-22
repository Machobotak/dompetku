<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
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
        return [
            'category_id' => Category::factory(),
            'user_id' => fn (array $attributes) => Category::find($attributes['category_id'])->user_id,
            'amount' => fake()->numberBetween(5, 500) * 1000,
            'date' => fake()->dateTimeBetween('-3 months')->format('Y-m-d'),
            'note' => fake()->optional()->sentence(3),
        ];
    }
}
