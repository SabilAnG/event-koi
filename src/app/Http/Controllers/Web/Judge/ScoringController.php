<?php

namespace App\Http\Controllers\Web\Judge;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Judge;
use App\Models\RegistrationItem;
use App\Models\ScoreCategory;
use App\Services\Scoring\ScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ScoringController extends Controller
{
    public function __construct(protected ScoringService $scoring)
    {
    }

    public function eventList(Request $request): View
    {
        $user  = $request->user();
        $judge = Judge::where('user_id', $user->id)->first();

        if ($judge) {
            // Juri: hanya event yang ditugaskan kepadanya
            $events = Event::query()
                ->whereHas('judgeAssignments', fn ($q) => $q->where('judge_id', $judge->id))
                ->latest()
                ->get();
        } elseif ($user->hasRole('super-admin')) {
            // Super-admin: akses penuh — lihat semua event
            $events = Event::query()->latest()->get();
        } else {
            abort(403, 'Anda bukan juri.');
        }

        return view('judge.events', compact('events'));
    }

    public function panel(Request $request, Event $event): View
    {
        $judge = $this->resolveAssignedJudge($request, $event);

        $items = RegistrationItem::query()
            ->whereHas('registration', fn ($q) => $q->where('event_id', $event->id)->where('status', 'approved'))
            ->with(['contestant', 'eventCategory', 'scores' => fn ($q) => $q->where('judge_id', $judge->id)])
            ->get();
        $categories = ScoreCategory::where('event_id', $event->id)->orderBy('sort_order')->get();

        return view('judge.panel', compact('event', 'items', 'categories', 'judge'));
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        // 1) Auth: hanya juri yang ditugaskan ke event ini
        $judge = $this->resolveAssignedJudge($request, $event);

        // 2) Auth: hanya event yang sedang aktif (ongoing) atau published yang bisa di-input
        //    Setelah finished/cancelled, scoring DIKUNCI (kecuali super-admin)
        $eventStatus = $event->status?->value ?? $event->status;
        if (in_array($eventStatus, ['finished', 'cancelled']) && ! $request->user()->hasRole('super-admin')) {
            abort(403, 'Event sudah selesai. Nilai tidak dapat diubah.');
        }
        if ($eventStatus === 'draft') {
            abort(403, 'Event masih draft. Tidak bisa input nilai.');
        }

        // 3) Validate input
        $data = $request->validate([
            'registration_item_id' => [
                'required',
                Rule::exists('registration_items', 'id')
                    ->where(fn ($q) => $q->whereIn('registration_id',
                        \App\Models\Registration::where('event_id', $event->id)
                            ->where('status', 'approved')
                            ->pluck('id')
                    )),
            ],
            'score_category_id' => [
                'required',
                Rule::exists('score_categories', 'id')->where('event_id', $event->id),
            ],
            'score' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'registration_item_id.exists' => 'Kontestan tidak terdaftar di event ini atau pendaftaran belum disetujui.',
            'score_category_id.exists'    => 'Kategori nilai tidak valid untuk event ini.',
        ]);

        $item     = RegistrationItem::findOrFail($data['registration_item_id']);
        $category = ScoreCategory::findOrFail($data['score_category_id']);

        // 4) Score range: tidak boleh > max_score kategori
        $maxScore = (float) ($category->max_score ?? 100);
        if ($data['score'] > $maxScore) {
            throw ValidationException::withMessages([
                'score' => "Nilai maksimum untuk kategori {$category->name} adalah {$maxScore}.",
            ]);
        }

        $this->scoring->recordScore($judge, $item, $category, (float) $data['score'], $data['notes'] ?? null);
        $this->scoring->rebuildRankings($event);

        return back()->with('success', 'Nilai tersimpan.');
    }

    /**
     * Pastikan user adalah juri yang ditugaskan ke event ini.
     * Super-admin selalu boleh.
     */
    private function resolveAssignedJudge(Request $request, Event $event): Judge
    {
        $user = $request->user();
        $judge = Judge::where('user_id', $user->id)->first();

        if (! $judge) {
            if ($user->hasRole('super-admin')) {
                // Super-admin override: provision profil juri otomatis agar bisa menilai
                $judge = Judge::create([
                    'user_id'        => $user->id,
                    'specialization' => 'Super Admin (override)',
                    'status'         => 'active',
                ]);
            } else {
                abort(403, 'Anda bukan juri.');
            }
        }

        $isAssigned = $event->judgeAssignments()->where('judge_id', $judge->id)->exists();
        if (! $isAssigned && ! $user->hasRole('super-admin')) {
            abort(403, 'Anda tidak ditugaskan untuk menjuri event ini.');
        }

        return $judge;
    }
}
