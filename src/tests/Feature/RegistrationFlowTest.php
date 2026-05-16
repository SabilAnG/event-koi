<?php

namespace Tests\Feature;

use App\Enums\RegistrationStatus;
use App\Models\Contestant;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_participant_can_register_to_an_open_event(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('participant');

        $contestant = Contestant::factory()->create(['user_id' => $user->id]);
        $event      = Event::factory()->create();
        $category   = EventCategory::factory()->create(['event_id' => $event->id, 'fee' => 100000]);

        $this->actingAs($user)
            ->post('/events/'.$event->id.'/register', [
                'items' => [
                    ['contestant_id' => $contestant->id, 'event_category_id' => $category->id, 'fee' => 100000],
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'user_id'  => $user->id,
            'status'   => RegistrationStatus::Pending->value,
        ]);
    }

    public function test_registration_blocked_when_event_closed(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('participant');

        $contestant = Contestant::factory()->create(['user_id' => $user->id]);
        $event      = Event::factory()->registrationClosed()->create();
        $category   = EventCategory::factory()->create(['event_id' => $event->id]);

        $this->actingAs($user)
            ->post('/events/'.$event->id.'/register', [
                'items' => [['contestant_id' => $contestant->id, 'event_category_id' => $category->id]],
            ])
            ->assertStatus(422);
    }
}
