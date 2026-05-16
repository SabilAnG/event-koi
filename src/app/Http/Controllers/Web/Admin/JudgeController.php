<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Judge;
use App\Models\JudgeAssignment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JudgeController extends Controller
{
    public function index(Request $request): View
    {
        $judges = Judge::query()
            ->with('user', 'assignments.event')
            ->latest()
            ->paginate(20);
        $events = Event::orderBy('start_date', 'desc')->take(50)->get();
        $candidates = User::role(RoleName::Judge->value)->orderBy('name')->get();
        return view('admin.judges.index', compact('judges', 'events', 'candidates'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id'        => 'required|exists:users,id',
            'specialization' => 'nullable|string|max:160',
            'license_number' => 'nullable|string|max:80',
        ]);
        $judge = Judge::firstOrCreate(
            ['user_id' => $data['user_id']],
            ['specialization' => $data['specialization'] ?? null,
             'license_number' => $data['license_number'] ?? null,
             'status'         => 'active'],
        );
        return back()->with('success', 'Juri ditambahkan.');
    }

    public function assign(Request $request, Judge $judge): RedirectResponse
    {
        $data = $request->validate([
            'event_id' => 'required|exists:events,id',
            'role'     => 'required|string|in:head_judge,judge,assistant',
        ]);
        JudgeAssignment::firstOrCreate([
            'judge_id' => $judge->id,
            'event_id' => $data['event_id'],
            'event_category_id' => null,
        ], ['role' => $data['role']]);
        return back()->with('success', 'Penugasan disimpan.');
    }

    public function destroyAssignment(JudgeAssignment $assignment): RedirectResponse
    {
        $assignment->delete();
        return back()->with('success', 'Penugasan dihapus.');
    }
}
