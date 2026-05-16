<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contestant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContestantManagementController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->input('q', ''));
        $contestants = Contestant::query()
            ->with('owner')
            ->when($q !== '', fn ($qb) => $qb->where(fn ($w) =>
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('breed', 'like', "%{$q}%")
                  ->orWhere('variety', 'like', "%{$q}%")
            ))
            ->latest()
            ->paginate(20)
            ->withQueryString();
        return view('admin.contestants.index', compact('contestants', 'q'));
    }

    public function show(Contestant $contestant): View
    {
        $contestant->load('owner', 'photos');
        return view('admin.contestants.show', compact('contestant'));
    }
}
