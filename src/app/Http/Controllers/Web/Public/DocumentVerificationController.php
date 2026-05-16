<?php

namespace App\Http\Controllers\Web\Public;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Ranking;
use App\Models\RegistrationItem;
use App\Support\DocumentCode;
use Illuminate\View\View;

class DocumentVerificationController extends Controller
{
    public function show(string $code): View
    {
        $parsed = DocumentCode::parse($code);
        $result = [
            'code'  => strtoupper(trim($code)),
            'valid' => false,
            'type'  => null,
            'data'  => null,
            'reason'=> 'Format kode tidak dikenali.',
        ];

        if (! $parsed) {
            return view('public.verify', compact('result'));
        }

        $result['type'] = $parsed['type'];

        switch ($parsed['type']) {
            case DocumentCode::TYPE_TICKET:
                $item = RegistrationItem::with(['contestant.owner', 'eventCategory', 'registration.event.venue'])
                    ->find($parsed['id']);
                if (! $item) { $result['reason'] = 'Tiket tidak ditemukan.'; break; }

                $fingerprint = self::ticketFingerprint($item);
                if (DocumentCode::verify($code, DocumentCode::TYPE_TICKET, $item->id, $fingerprint)) {
                    $regStatus = $item->registration?->status?->value ?? $item->registration?->status;
                    $result['valid']  = $regStatus === 'approved';
                    $result['reason'] = $result['valid'] ? null : 'Tiket valid tapi pendaftaran belum disetujui / dibatalkan.';
                    $result['data'] = [
                        'judul'      => 'Tiket Peserta',
                        'event'      => $item->registration?->event?->title,
                        'tanggal'    => optional($item->registration?->event?->start_date)->locale('id')->translatedFormat('d F Y'),
                        'venue'      => $item->registration?->event?->venue?->name.', '.$item->registration?->event?->venue?->city,
                        'koi'        => $item->contestant?->name,
                        'kategori'   => $item->eventCategory?->name,
                        'pemilik'    => $item->contestant?->owner?->name,
                        'status'     => $regStatus,
                    ];
                } else {
                    $result['reason'] = 'Tanda tangan digital tidak cocok — dokumen palsu / sudah diubah.';
                }
                break;

            case DocumentCode::TYPE_INVOICE:
                $inv = Invoice::with(['user', 'registration.event'])->find($parsed['id']);
                if (! $inv) { $result['reason'] = 'Invoice tidak ditemukan.'; break; }

                $fingerprint = self::invoiceFingerprint($inv);
                if (DocumentCode::verify($code, DocumentCode::TYPE_INVOICE, $inv->id, $fingerprint)) {
                    $result['valid']  = true;
                    $result['data'] = [
                        'judul'   => 'Invoice Pembayaran',
                        'nomor'   => $inv->number,
                        'event'   => $inv->registration?->event?->title,
                        'pemilik' => $inv->user?->name,
                        'total'   => 'Rp '.number_format($inv->total, 0, ',', '.'),
                        'status'  => $inv->status?->value ?? $inv->status,
                    ];
                } else {
                    $result['reason'] = 'Tanda tangan digital tidak cocok — dokumen palsu / sudah diubah.';
                }
                break;

            case DocumentCode::TYPE_CERTIFICATE:
                $rank = Ranking::with(['event.venue', 'category', 'registrationItem.contestant.owner'])
                    ->find($parsed['id']);
                if (! $rank) { $result['reason'] = 'Sertifikat tidak ditemukan.'; break; }

                $fingerprint = self::certificateFingerprint($rank);
                if (DocumentCode::verify($code, DocumentCode::TYPE_CERTIFICATE, $rank->id, $fingerprint)) {
                    $result['valid']  = true;
                    $result['data'] = [
                        'judul'    => 'Sertifikat Penghargaan',
                        'event'    => $rank->event?->title,
                        'kategori' => $rank->category?->name,
                        'peringkat'=> '#'.$rank->rank,
                        'award'    => $rank->award ?? '-',
                        'koi'      => $rank->registrationItem?->contestant?->name,
                        'pemilik'  => $rank->registrationItem?->contestant?->owner?->name,
                        'skor'     => number_format($rank->total_score, 2),
                    ];
                } else {
                    $result['reason'] = 'Tanda tangan digital tidak cocok — dokumen palsu / sudah diubah.';
                }
                break;

            default:
                $result['reason'] = 'Jenis dokumen tidak dikenali.';
        }

        return view('public.verify', compact('result'));
    }

    // ─── Fingerprint definitions (HARUS sama dengan yang dipakai saat generate PDF) ───

    public static function ticketFingerprint(RegistrationItem $item): string
    {
        return implode(':', [
            $item->contestant_id,
            $item->registration?->event_id,
            $item->registration?->user_id,
            $item->event_category_id,
        ]);
    }

    public static function invoiceFingerprint(Invoice $inv): string
    {
        return implode(':', [
            $inv->number,
            $inv->user_id,
            (int) $inv->total,
            $inv->registration_id,
        ]);
    }

    public static function certificateFingerprint(Ranking $rank): string
    {
        return implode(':', [
            $rank->event_id,
            $rank->event_category_id,
            $rank->registration_item_id,
            $rank->rank,
        ]);
    }
}
