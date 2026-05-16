<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Invoice;
use App\Models\Ranking;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function registrations(Request $request): StreamedResponse
    {
        $eventId = $request->integer('event_id');
        $filename = 'pendaftaran_'.now()->format('Y-m-d_His').'.csv';

        $rows = Registration::query()
            ->with(['user', 'event', 'items.contestant', 'items.eventCategory'])
            ->when($eventId, fn ($q) => $q->where('event_id', $eventId))
            ->latest()
            ->get();

        return $this->stream($filename, function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['No', 'Invoice', 'Event', 'Nama Peserta', 'Email', 'Telepon', 'Status', 'Pembayaran', 'Total', 'Jumlah Koi', 'Tgl Daftar']);
            foreach ($rows as $i => $r) {
                fputcsv($out, [
                    $i + 1,
                    $r->invoice_number,
                    $r->event?->title,
                    $r->user?->name,
                    $r->user?->email,
                    $r->user?->phone,
                    $r->status?->value ?? $r->status,
                    $r->payment_status,
                    $r->total_amount,
                    $r->items->count(),
                    optional($r->registered_at)->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        });
    }

    public function contestants(Request $request): StreamedResponse
    {
        $eventId = $request->integer('event_id');
        $filename = 'kontestan_'.now()->format('Y-m-d_His').'.csv';

        $query = \App\Models\RegistrationItem::with(['contestant.owner', 'eventCategory', 'registration.event']);
        if ($eventId) {
            $query->whereHas('registration', fn ($q) => $q->where('event_id', $eventId)->where('status', 'approved'));
        }
        $items = $query->get();

        return $this->stream($filename, function () use ($items) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['No', 'Event', 'Kategori', 'Nama Koi', 'Breed', 'Variety', 'Ukuran (cm)', 'Pemilik', 'Email Pemilik', 'WA Pemilik']);
            foreach ($items as $i => $it) {
                fputcsv($out, [
                    $i + 1,
                    $it->registration?->event?->title,
                    $it->eventCategory?->name,
                    $it->contestant?->name,
                    $it->contestant?->breed,
                    $it->contestant?->variety,
                    $it->contestant?->size_cm,
                    $it->contestant?->owner?->name,
                    $it->contestant?->owner?->email,
                    $it->contestant?->owner?->phone,
                ]);
            }
            fclose($out);
        });
    }

    public function rankings(Request $request): StreamedResponse
    {
        $eventId = $request->integer('event_id');
        $event = Event::findOrFail($eventId);
        $filename = 'ranking_'.\Illuminate\Support\Str::slug($event->title).'_'.now()->format('Y-m-d').'.csv';

        $rankings = Ranking::where('event_id', $eventId)
            ->with(['category', 'registrationItem.contestant.owner'])
            ->orderBy('event_category_id')
            ->orderBy('rank')
            ->get();

        return $this->stream($filename, function () use ($rankings, $event) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Event: '.$event->title]);
            fputcsv($out, []);
            fputcsv($out, ['No', 'Kategori', 'Rank', 'Nama Koi', 'Pemilik', 'Total Skor', 'Award']);
            foreach ($rankings as $i => $r) {
                fputcsv($out, [
                    $i + 1,
                    $r->category?->name,
                    $r->rank,
                    $r->registrationItem?->contestant?->name,
                    $r->registrationItem?->contestant?->owner?->name,
                    $r->total_score,
                    $r->award,
                ]);
            }
            fclose($out);
        });
    }

    public function invoices(Request $request): StreamedResponse
    {
        $filename = 'invoice_'.now()->format('Y-m-d_His').'.csv';
        $rows = Invoice::with(['user', 'registration.event'])->latest()->get();

        return $this->stream($filename, function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['No', 'Nomor Invoice', 'User', 'Email', 'Event', 'Subtotal', 'Total', 'Status', 'Tgl Jatuh Tempo', 'Tgl Bayar']);
            foreach ($rows as $i => $inv) {
                fputcsv($out, [
                    $i + 1,
                    $inv->number,
                    $inv->user?->name,
                    $inv->user?->email,
                    $inv->registration?->event?->title,
                    $inv->subtotal,
                    $inv->total,
                    $inv->status?->value ?? $inv->status,
                    optional($inv->due_date)->format('Y-m-d'),
                    optional($inv->paid_at)->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        });
    }

    private function stream(string $filename, \Closure $callback): StreamedResponse
    {
        return response()->stream($callback, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'no-cache, no-store',
        ]);
    }
}
