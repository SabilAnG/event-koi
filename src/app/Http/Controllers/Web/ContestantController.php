<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContestantRequest;
use App\Models\Contestant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContestantController extends Controller
{
    public function index(Request $request): View
    {
        $items = Contestant::where('user_id', $request->user()->id)->latest()->paginate(15);
        return view('contestants.index', ['contestants' => $items]);
    }

    public function create(): View
    {
        $this->authorize('create', Contestant::class);
        return view('contestants.create');
    }

    public function store(StoreContestantRequest $request): RedirectResponse
    {
        $this->authorize('create', Contestant::class);
        $contestant = Contestant::create([
            'user_id' => $request->user()->id,
            ...$request->validated(),
        ]);

        if ($request->hasFile('photo')) {
            $path = app(\App\Services\ImageOptimizer::class)
                ->store($request->file('photo'), 'contestants', 1600, 82);
            $contestant->update(['photo' => $path]);
        }

        return redirect()->route('contestants.index')->with('success', 'Kontestan berhasil dibuat.');
    }

    public function show(Contestant $contestant): View
    {
        $this->authorize('view', $contestant);
        $contestant->load(['photos', 'documents', 'histories.event']);
        return view('contestants.show', compact('contestant'));
    }

    public function edit(Contestant $contestant): View
    {
        $this->authorize('update', $contestant);
        return view('contestants.edit', compact('contestant'));
    }

    public function update(StoreContestantRequest $request, Contestant $contestant): RedirectResponse
    {
        $this->authorize('update', $contestant);
        $data = $request->validated();

        // Anti-cheat: kalau koi sudah terdaftar di event aktif,
        // field kompetisi (size/breed/varietas/dll) tidak boleh diubah.
        if ($contestant->isLockedForCompetition() && ! $request->user()->hasRole('super-admin')) {
            foreach (Contestant::competitionFields() as $field) {
                unset($data[$field]);
            }
            $contestant->update($data);
            return redirect()->route('contestants.show', $contestant)
                ->with('warning', 'Koi sudah terdaftar di event — hanya nama & deskripsi yang dapat diubah. Data kompetisi (ukuran/breed/varietas) dikunci.');
        }

        $contestant->update($data);
        return redirect()->route('contestants.show', $contestant)->with('success', 'Kontestan diperbarui.');
    }

    public function destroy(Contestant $contestant): RedirectResponse
    {
        $this->authorize('delete', $contestant);
        // Anti-cheat: tidak boleh hapus koi yang sudah pernah ikut event
        if ($contestant->registrationItems()->exists() && ! request()->user()->hasRole('super-admin')) {
            return back()->with('error', 'Tidak bisa hapus koi yang sudah pernah ikut event. Hubungi admin jika perlu.');
        }
        $contestant->delete();
        return redirect()->route('contestants.index')->with('success', 'Kontestan dihapus.');
    }
}
