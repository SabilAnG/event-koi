<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VenueController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->input('q', ''));
        $venues = Venue::query()
            ->when($q !== '', fn ($qb) => $qb->where(fn ($w) =>
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('city', 'like', "%{$q}%")
                  ->orWhere('province', 'like', "%{$q}%")
            ))
            ->latest()
            ->paginate(15)
            ->withQueryString();
        return view('admin.venues.index', compact('venues', 'q'));
    }

    public function create(): View
    {
        return view('admin.venues.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug($data['name']).'-'.now()->format('Ymd');
        Venue::create($data);
        return redirect()->route('admin.venues.index')->with('success', 'Venue dibuat.');
    }

    public function edit(Venue $venue): View
    {
        return view('admin.venues.edit', compact('venue'));
    }

    public function update(Request $request, Venue $venue): RedirectResponse
    {
        $venue->update($this->validateData($request));
        return redirect()->route('admin.venues.index')->with('success', 'Venue diperbarui.');
    }

    public function destroy(Venue $venue): RedirectResponse
    {
        $venue->delete();
        return redirect()->route('admin.venues.index')->with('success', 'Venue dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name'     => 'required|string|max:160',
            'city'     => 'nullable|string|max:80',
            'province' => 'nullable|string|max:80',
            'country'  => 'nullable|string|max:80',
            'address'  => 'nullable|string|max:255',
            'capacity' => 'nullable|integer|min:0',
        ]);
    }
}
