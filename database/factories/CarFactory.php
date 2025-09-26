<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'  => $this->faker->name,
            'type'  => $this->faker->randomElement(['BMW', 'Mercedes', 'Audi', 'Ferrari', 'Lamborgini', 'Porsche', 'Bentley', 'Volkswagen', 'Opel', 'Fiat']) ,
            'color'  => $this->faker->colorName ,
            'plate_number'  => $this->faker->unique()->randomNumber(6),
            'model'  => $this->faker->year() ,
            'status'  => $this->faker->randomElement(['Good', 'VeryGood', 'Bad']) ,
            'image'  => '16969294081.jpg',
            'lencese_image'  => '16969294082.jpg',
            'created_at'  => $this->faker->dateTimeBetween($startDate = '-10 years', $endDate = 'now'),
            'updated_at'  => $this->faker->dateTimeBetween($startDate = '-10 years', $endDate = 'now'),
        ];
    }
}
