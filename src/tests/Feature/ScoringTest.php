<?php

namespace Tests\Feature;

use App\Models\Contestant;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Judge;
use App\Models\Ranking;
use App\Models\Registration;
use App\Models\RegistrationItem;
use App\Models\ScoreCategory;
use App\Models\User;
use App\Services\Scoring\ScoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_judge_score_updates_ranking_and_awards(): void
    {
        $event    = Event::factory()->create();
        $category = EventCategory::factory()->create(['event_id' => $event->id]);

        $sc1 = ScoreCategory::factory()->create(['code' => 'BODY', 'weight' => 1.5]);
        $sc2 = ScoreCategory::factory()->create(['code' => 'COLOR', 'weight' => 1.25]);

        [$user1, $user2] = User::factory()->count(2)->create();
        [$c1, $c2]       = [
            Contestant::factory()->create(['user_id' => $user1->id]),
            Contestant::factory()->create(['user_id' => $user2->id]),
        ];

        $reg1 = Registration::factory()->approved()->create(['event_id' => $event->id, 'user_id' => $user1->id]);
        $reg2 = Registration::factory()->approved()->create(['event_id' => $event->id, 'user_id' => $user2->id]);

        $item1 = RegistrationItem::create([
            'registration_id'   => $reg1->id, 'contestant_id' => $c1->id,
            'event_category_id' => $category->id, 'fee' => 0,
        ]);
        $item2 = RegistrationItem::create([
            'registration_id'   => $reg2->id, 'contestant_id' => $c2->id,
            'event_category_id' => $category->id, 'fee' => 0,
        ]);

        $judgeUser = User::factory()->create();
        $judge     = Judge::factory()->create(['user_id' => $judgeUser->id]);

        $service = app(ScoringService::class);
        $service->recordScore($judge, $item1, $sc1, 95);
        $service->recordScore($judge, $item1, $sc2, 92);
        $service->recordScore($judge, $item2, $sc1, 80);
        $service->recordScore($judge, $item2, $sc2, 78);
        $service->rebuildRankings($event);

        $r1 = Ranking::where('registration_item_id', $item1->id)->firstOrFail();
        $r2 = Ranking::where('registration_item_id', $item2->id)->firstOrFail();

        $this->assertSame(1, (int) $r1->rank);
        $this->assertSame(2, (int) $r2->rank);
        $this->assertStringContainsString('Grand Champion', (string) $r1->award);
    }
}
