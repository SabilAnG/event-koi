<?php

namespace App\Http\Controllers\Web\Public;

use App\Http\Controllers\Controller;
use App\Models\RegistrationItem;
use App\Support\DocumentCode;
use Illuminate\View\View;

class CheckinController extends Controller
{
    /**
     * Scan QR tiket di lokasi event → tandai hadir otomatis.
     * Kode tiket bertanda tangan digital (anti-palsu); hanya tiket asli
     * & pendaftaran sudah disetujui yang bisa check-in. Idempotent.
     */
    public function confirm(string $code): View
    {
        $parsed = DocumentCode::parse($code);
        $result = [
            'code'    => strtoupper(trim($code)),
            'valid'   => false,
            'already' => false,
            'reason'  => 'Format kode tiket tidak dikenali.',
            'data'    => null,
            'at'      => null,
        ];

        if (! $parsed || $parsed['type'] !== DocumentCode::TYPE_TICKET) {
            $result['reason'] = 'Kode ini bukan tiket peserta yang sah.';
            return view('public.checkin', compact('result'));
        }

        $item = RegistrationItem::with(['contestant.owner', 'eventCategory', 'registration.event.venue'])
            ->find($parsed['id']);

        if (! $item) {
            $result['reason'] = 'Tiket tidak ditemukan.';
            return view('public.checkin', compact('result'));
        }

        $fingerprint = DocumentVerificationController::ticketFingerprint($item);
        if (! DocumentCode::verify($code, DocumentCode::TYPE_TICKET, $item->id, $fingerprint)) {
            $result['reason'] = 'Tanda tangan digital tidak cocok — tiket palsu / sudah diubah.';
            return view('public.checkin', compact('result'));
        }

        $regStatus = $item->registration?->status?->value ?? $item->registration?->status;
        if ($regStatus !== 'approved') {
            $result['reason'] = 'Pendaftaran belum disetujui — tiket belum berlaku untuk check-in.';
            return view('public.checkin', compact('result'));
        }

        // Tiket sah & disetujui → tandai hadir (idempotent)
        if ($item->checked_in_at === null) {
            $item->forceFill([
                'checked_in_at' => now(),
                'checked_in_by' => 'QR scan lokasi',
            ])->save();
        } else {
            $result['already'] = true;
        }

        $result['valid']  = true;
        $result['reason'] = null;
        $result['at']     = $item->checked_in_at;
        $result['data']   = [
            'event'    => $item->registration?->event?->title,
            'venue'    => trim(($item->registration?->event?->venue?->name ?? '').', '.($item->registration?->event?->venue?->city ?? ''), ', '),
            'tanggal'  => optional($item->registration?->event?->start_date)->locale('id')->translatedFormat('d F Y'),
            'koi'      => $item->contestant?->name,
            'kategori' => $item->eventCategory?->name,
            'pemilik'  => $item->contestant?->owner?->name,
            'antrian'  => $item->queue_number,
        ];

        return view('public.checkin', compact('result'));
    }
}
