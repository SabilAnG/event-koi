<?php

namespace App\Http\Controllers\Web\Public;

use App\Http\Controllers\Controller;
use App\Models\RegistrationItem;
use App\Support\DocumentCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Symfony\Component\HttpFoundation\Response;

class TicketPdfController extends Controller
{
    public function __invoke(Request $request, RegistrationItem $item): Response
    {
        $item->load(['contestant.owner', 'eventCategory', 'registration.event.venue', 'registration.user']);

        // Authz: hanya owner registration ATAU admin/judge yang bisa download
        $user = $request->user();
        $isOwner = $user && $item->registration?->user_id === $user->id;
        $isPrivileged = $user && $user->hasAnyRole(['super-admin', 'eo-admin', 'judge']);
        abort_unless($isOwner || $isPrivileged, 403, 'Tiket ini bukan milik Anda.');

        $regStatus = $item->registration?->status?->value ?? $item->registration?->status;
        abort_unless($regStatus === 'approved', 403, 'Tiket baru tersedia setelah pendaftaran disetujui.');

        // Kode unik anti-palsu
        $fingerprint = DocumentVerificationController::ticketFingerprint($item);
        $code = DocumentCode::generate(DocumentCode::TYPE_TICKET, $item->id, $fingerprint);

        // QR tiket → URL check-in di lokasi. Scan = otomatis tandai hadir +
        // sekaligus membuktikan keaslian (kode bertanda tangan digital).
        $verifyQr = base64_encode(
            QrCode::format('svg')->size(300)->margin(0)->errorCorrection('H')
                ->generate(DocumentCode::checkinUrl($code))
        );

        $pdf = Pdf::loadView('pdf.ticket', [
            'item'     => $item,
            'code'     => $code,
            'verifyQr' => $verifyQr,
        ])->setPaper('a5', 'landscape');

        return $pdf->stream('tiket-'.$code.'.pdf');
    }
}
