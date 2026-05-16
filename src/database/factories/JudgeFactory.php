<?php

namespace Database\Factories;

use App\Models\Judge;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class JudgeFactory extends Factory
{
    protected $model = Judge::class;

    public function definition(): array
    {
        return [
            'user_id'        => User::factory(),
            'specialization' => fake()->randomElement(['Kohaku', 'Sanke', 'All Variety']),
            'license_number' => fake()->unique()->bothify('JG-####'),
            'status'         => 'active',
        ];
    }
}
