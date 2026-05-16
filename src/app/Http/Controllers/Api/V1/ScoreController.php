<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Judge;
use App\Models\RegistrationItem;
use App\Models\ScoreCategory;
use App\Services\Scoring\ScoringService;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function __construct(protected ScoringService $scoring)
    {
    }

    public function store(Request $request, Event $event)
    {
        $data = $request->validate([
            'registration_item_id' => ['required', 'exists:registration_items,id'],
            'score_category_id'    => ['required', 'exists:score_categories,id'],
            'score'                => ['required', 'numeric', 'min:0', 'max:100'],
            'notes'                => ['nullable', 'string', 'max:500'],
        ]);

        $judge    = Judge::where('user_id', $request->user()->id)->firstOrFail();
        $item     = RegistrationItem::findOrFail($data['registration_item_id']);
        $category = ScoreCategory::findOrFail($data['score_category_id']);

        $score = $this->scoring->recordScore($judge, $item, $category, (float) $data['score'], $data['notes'] ?? null);
        $this->scoring->rebuildRankings($event);

        return response()->json($score, 201);
    }
}
