<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RoomTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Standard',
                'Deluxe',
                'Suite',
                'Presidential',
            ]),

            'description' => fake()->sentence(),

            'price_per_night' => fake()->randomFloat(2, 300, 2000),

            'capacity' => fake()->numberBetween(1, 4),
        ];
    }
}