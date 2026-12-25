<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sale>
 */
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'customer_id' => null,
            'user_id' => User::factory(),
            'invoice_number' => fake()->unique()->numerify('INV-########'),
            'status' => 'completed',
            'subtotal_minor' => 0,
            'total_minor' => 0,
            'sold_at' => now(),
        ];
    }
}
