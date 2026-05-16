<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventCategoryFactory extends Factory
{
    protected $model = EventCategory::class;

    public function definition(): array
    {
        return [
            'event_id'   => Event::factory(),
            'name'       => fake()->randomElement(['Kohaku Size 2', 'Sanke Size 3', 'Showa Size 4']),
            'code'       => fake()->unique()->bothify('CAT-##??'),
            'size_range' => '15-25cm',
            'fee'        => 250000,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
