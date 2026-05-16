<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventCategoryController extends Controller
{
    public function index(Event $event): View
    {
        $categories = $event->categories()->orderBy('sort_order')->orderBy('name')->get();
        return view('admin.event-categories.index', compact('event', 'categories'));
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validateData($request, $event);
        $data['event_id'] = $event->id;
        EventCategory::create($data);
        return redirect()->route('admin.events.categories.index', $event)
            ->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Event $event, EventCategory $category): RedirectResponse
    {
        abort_unless($category->event_id === $event->id, 404);
        $category->update($this->validateData($request, $event, $category->id));
        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Event $event, EventCategory $category): RedirectResponse
    {
        abort_unless($category->event_id === $event->id, 404);
        if ($category->registrationItems()->exists()) {
            return back()->with('error', 'Tidak bisa hapus kategori yang sudah punya pendaftar.');
        }
        $category->delete();
        return back()->with('success', 'Kategori dihapus.');
    }

    private function validateData(Request $request, Event $event, ?int $ignoreId = null): array
    {
        $rules = [
            'name'        => 'required|string|max:120',
            'code'        => 'nullable|string|max:30',
            'description' => 'nullable|string|max:500',
            'size_range'  => 'nullable|string|max:80',
            'breed_filter'=> 'nullable|string|max:120',
            'quota'       => 'nullable|integer|min:0',
            'fee'         => 'required|numeric|min:0',
            'sort_order'  => 'nullable|integer|min:0',
        ];
        $data = $request->validate($rules);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['fee'] = (float) $data['fee'];
        return $data;
    }
}
