<?php

namespace Database\Factories;

use App\Models\ScoreCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScoreCategoryFactory extends Factory
{
    protected $model = ScoreCategory::class;

    public function definition(): array
    {
        return [
            'event_id'   => null,
            'name'       => fake()->randomElement(['Body', 'Color', 'Pattern', 'Elegance']),
            'code'       => fake()->unique()->bothify('SC-####'),
            'max_score'  => 100,
            'weight'     => 1.00,
            'sort_order' => fake()->numberBetween(1, 5),
        ];
    }
}
