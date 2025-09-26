<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Driver>
 */
class DriverFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'gender' => $this->faker->randomElement(['Male', 'Female']),
            'birth_date' => $this->faker->date(),
            'national_id' => $this->faker->unique()->randomNumber(9),
            'passport' => $this->faker->unique()->randomNumber(9),
            'address' => $this->faker->address,
            'phone' => $this->faker->phoneNumber,
            'email' => $this->faker->email,
            'license'  => '1696929408143',
            'nationality' => $this->faker->country,
            'family_phone' => $this->faker->phoneNumber,
            'family_address' => $this->faker->address,
            'image' => '16969294081.jpg',
            'lencese_image' => '16969294082.jpg',
            'created_at'  => $this->faker->dateTimeBetween($startDate = '-10 years', $endDate = 'now'),
            'updated_at'  => $this->faker->dateTimeBetween($startDate = '-10 years', $endDate = 'now'),

        ];
    }
}
