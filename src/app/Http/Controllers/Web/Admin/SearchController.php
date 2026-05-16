<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contestant;
use App\Models\Event;
use App\Models\Invoice;
use App\Models\Registration;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->input('q', ''));
        $results = $this->search($q, 25);
        return view('admin.search.index', compact('q', 'results'));
    }

    public function quick(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }
        $results = $this->search($q, 5);
        $flat = [];
        foreach ($results as $type => $items) {
            foreach ($items as $item) {
                $flat[] = ['type' => $type] + $item;
            }
        }
        return response()->json(['results' => $flat]);
    }

    private function search(string $q, int $limit = 5): array
    {
        if ($q === '') {
            return ['events' => [], 'users' => [], 'contestants' => [], 'registrations' => [], 'invoices' => [], 'venues' => []];
        }

        $like = "%{$q}%";

        return [
            'events' => Event::where('title', 'like', $like)
                ->orWhere('slug', 'like', $like)
                ->limit($limit)->get()
                ->map(fn ($e) => [
                    'id'    => $e->id,
                    'title' => $e->title,
                    'sub'   => optional($e->start_date)->format('d M Y'),
                    'url'   => route('admin.events.edit', $e),
                ])->toArray(),

            'users' => User::where('name', 'like', $like)->orWhere('email', 'like', $like)
                ->limit($limit)->get()
                ->map(fn ($u) => [
                    'id'    => $u->id,
                    'title' => $u->name,
                    'sub'   => $u->email,
                    'url'   => auth()->user()->hasRole('super-admin') ? route('admin.users.edit', $u) : '#',
                ])->toArray(),

            'contestants' => Contestant::with('owner')->where('name', 'like', $like)
                ->orWhere('breed', 'like', $like)
                ->limit($limit)->get()
                ->map(fn ($c) => [
                    'id'    => $c->id,
                    'title' => $c->name,
                    'sub'   => "{$c->breed} · {$c->owner?->name}",
                    'url'   => route('admin.contestants.show', $c),
                ])->toArray(),

            'registrations' => Registration::with('user', 'event')->where('invoice_number', 'like', $like)
                ->limit($limit)->get()
                ->map(fn ($r) => [
                    'id'    => $r->id,
                    'title' => $r->invoice_number,
                    'sub'   => "{$r->user?->name} → {$r->event?->title}",
                    'url'   => route('admin.registrations.index'),
                ])->toArray(),

            'invoices' => Invoice::with('user')->where('number', 'like', $like)
                ->limit($limit)->get()
                ->map(fn ($inv) => [
                    'id'    => $inv->id,
                    'title' => $inv->number,
                    'sub'   => "{$inv->user?->name} · Rp ".number_format($inv->total, 0, ',', '.'),
                    'url'   => route('admin.invoices.index'),
                ])->toArray(),

            'venues' => Venue::where('name', 'like', $like)->orWhere('city', 'like', $like)
                ->limit($limit)->get()
                ->map(fn ($v) => [
                    'id'    => $v->id,
                    'title' => $v->name,
                    'sub'   => "{$v->city}, {$v->province}",
                    'url'   => route('admin.venues.edit', $v),
                ])->toArray(),
        ];
    }
}
