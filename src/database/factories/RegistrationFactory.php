<?php

namespace Database\Factories;

use App\Enums\RegistrationStatus;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class RegistrationFactory extends Factory
{
    protected $model = Registration::class;

    public function definition(): array
    {
        return [
            'event_id'       => Event::factory(),
            'user_id'        => User::factory(),
            'invoice_number' => 'REG-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
            'status'         => RegistrationStatus::Pending,
            'payment_status' => 'unpaid',
            'total_amount'   => 250000,
            'registered_at'  => now(),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status'         => RegistrationStatus::Approved,
            'payment_status' => 'paid',
            'paid_amount'    => 250000,
            'approved_at'    => now(),
        ]);
    }
}
