<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Trip>
 */
class TripFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'number' => $this->faker->numberBetween(1, 500),
            'destance' => $this->faker->numberBetween(1, 500),
            'date' => $this->faker->date(),
            'time' => $this->faker->time(),
            'car_id' => $this->faker->numberBetween(1, 500),
            'driver_id' => $this->faker->numberBetween(1, 500),
            'start_address' => $this->faker->address(),
            'end_address' => $this->faker->address(),
            'created_at'  => $this->faker->dateTimeBetween($startDate = '-10 years', $endDate = 'now'),
            'updated_at'  => $this->faker->dateTimeBetween($startDate = '-10 years', $endDate = 'now'),
        ];
    } 
}
