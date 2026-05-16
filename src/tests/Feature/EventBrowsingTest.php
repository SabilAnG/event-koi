<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventBrowsingTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_upcoming_events(): void
    {
        Event::factory()->count(3)->create();

        $this->get('/')
            ->assertOk()
            ->assertSee('Event Mendatang');
    }

    public function test_event_detail_page_renders(): void
    {
        $event = Event::factory()->create(['title' => 'Demo Show 2026']);

        $this->get('/events/'.$event->slug)
            ->assertOk()
            ->assertSee('Demo Show 2026');
    }

    public function test_event_index_filters_by_search(): void
    {
        Event::factory()->create(['title' => 'Bandung Open']);
        Event::factory()->create(['title' => 'Jakarta Champ']);

        $this->get('/events?search=Bandung')
            ->assertOk()
            ->assertSee('Bandung Open')
            ->assertDontSee('Jakarta Champ');
    }
}
