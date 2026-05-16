<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\League;
use App\Models\LeagueEvent;
use App\Models\LeagueSeason;
use App\Services\League\LeagueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LeagueManagementController extends Controller
{
    public function __construct(protected LeagueService $service)
    {
    }

    public function index(): View
    {
        $leagues = League::with('seasons')->latest()->paginate(15);
        return view('admin.leagues.index', compact('leagues'));
    }

    public function create(): View
    {
        return view('admin.leagues.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'scope'       => ['required', 'in:national,regional,club'],
            'description' => ['nullable', 'string'],
        ]);
        $data['slug']      = Str::slug($data['name']).'-'.fake()->unique()->randomNumber(4);
        $data['is_active'] = true;

        $league = League::create($data);
        return redirect()->route('admin.leagues.edit', $league)->with('success', 'Liga dibuat.');
    }

    public function edit(League $league): View
    {
        $league->load('seasons.events.event');
        return view('admin.leagues.edit', compact('league'));
    }

    public function update(Request $request, League $league): RedirectResponse
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'is_active'   => ['nullable', 'boolean'],
        ]);
        $league->update($data + ['is_active' => $request->boolean('is_active')]);
        return back()->with('success', 'Liga diperbarui.');
    }

    public function destroy(League $league): RedirectResponse
    {
        $league->delete();
        return redirect()->route('admin.leagues.index')->with('success', 'Liga dihapus.');
    }

    public function storeSeason(Request $request, League $league): RedirectResponse
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:120'],
            'starts_on' => ['nullable', 'date'],
            'ends_on'   => ['nullable', 'date', 'after_or_equal:starts_on'],
        ]);
        $league->seasons()->create($data + ['status' => 'open']);
        return back()->with('success', 'Season ditambahkan.');
    }

    public function attachEvent(Request $request, LeagueSeason $season): RedirectResponse
    {
        $data = $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'weight'   => ['nullable', 'numeric', 'min:0', 'max:5'],
        ]);
        LeagueEvent::firstOrCreate(
            ['league_season_id' => $season->id, 'event_id' => $data['event_id']],
            ['weight' => $data['weight'] ?? 1.00],
        );
        return back()->with('success', 'Event ditambahkan ke season.');
    }

    public function syncEvent(LeagueSeason $season, Event $event): RedirectResponse
    {
        $this->service->awardPointsForEvent($season, $event->id);
        return back()->with('success', 'Poin liga dihitung ulang dari event '.$event->title);
    }
}
