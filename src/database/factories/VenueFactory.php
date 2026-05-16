<?php

namespace Database\Factories;

use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class VenueFactory extends Factory
{
    protected $model = Venue::class;

    public function definition(): array
    {
        $name = fake()->company().' Arena';
        return [
            'name'     => $name,
            'slug'     => Str::slug($name).'-'.fake()->unique()->randomNumber(4),
            'city'     => fake()->city(),
            'province' => 'DKI Jakarta',
            'country'  => 'Indonesia',
        ];
    }
}
