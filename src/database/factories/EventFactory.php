<?php

namespace Database\Factories;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $title = 'Show '.fake()->city();
        return [
            'venue_id'           => Venue::factory(),
            'title'              => $title,
            'slug'               => Str::slug($title).'-'.fake()->unique()->randomNumber(4),
            'description'        => fake()->paragraph(),
            'status'             => EventStatus::Published,
            'start_date'         => now()->addDays(7),
            'end_date'           => now()->addDays(9),
            'registration_open'  => now()->subDay(),
            'registration_close' => now()->addDays(6),
            'entry_fee'          => 250000,
        ];
    }

    public function registrationClosed(): static
    {
        return $this->state(fn () => [
            'registration_open'  => now()->subDays(30),
            'registration_close' => now()->subDays(2),
        ]);
    }
}
