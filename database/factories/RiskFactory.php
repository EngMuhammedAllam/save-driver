<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Risk>
 */
class RiskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'risk' => $this->faker->word(),
            'car_id' => $this->faker->numberBetween(1, 500),
            'driver_id' => $this->faker->numberBetween(1, 500),
            'trip_id' => $this->faker->numberBetween(1, 500),

            'created_at'  => $this->faker->dateTimeBetween($startDate = '-10 years', $endDate = 'now'),
            'updated_at'  => $this->faker->dateTimeBetween($startDate = '-10 years', $endDate = 'now'),

        ];
    }
}
