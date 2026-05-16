<?php

namespace Database\Factories;

use App\Models\Contestant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContestantFactory extends Factory
{
    protected $model = Contestant::class;

    public function definition(): array
    {
        return [
            'user_id'   => User::factory(),
            'name'      => fake()->firstName(),
            'breed'     => fake()->randomElement(['Kohaku', 'Sanke', 'Showa', 'Asagi']),
            'gender'    => fake()->randomElement(['male', 'female', 'unknown']),
            'size_cm'   => fake()->numberBetween(15, 70),
            'birth_date'=> fake()->dateTimeBetween('-3 years', '-6 months')->format('Y-m-d'),
        ];
    }
}
