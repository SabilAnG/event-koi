<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\Public\DocumentVerificationController;
use App\Models\Ranking;
use App\Support\DocumentCode;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Symfony\Component\HttpFoundation\Response;

class CertificateController extends Controller
{
    public function show(Ranking $ranking): Response
    {
        $ranking->load(['event.venue', 'category', 'registrationItem.contestant.owner']);

        $fingerprint = DocumentVerificationController::certificateFingerprint($ranking);
        $code = DocumentCode::generate(DocumentCode::TYPE_CERTIFICATE, $ranking->id, $fingerprint);
        $verifyQr = base64_encode(
            QrCode::format('svg')->size(260)->margin(0)->errorCorrection('H')
                ->generate(DocumentCode::verifyUrl($code))
        );

        $pdf = Pdf::loadView('pdf.certificate', [
            'ranking'  => $ranking,
            'code'     => $code,
            'verifyQr' => $verifyQr,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream("sertifikat-{$code}.pdf");
    }
}
