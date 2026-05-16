<?php

namespace App\Http\Controllers\Web\Payment;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\Public\DocumentVerificationController;
use App\Models\Invoice;
use App\Support\DocumentCode;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Symfony\Component\HttpFoundation\Response;

class InvoicePdfController extends Controller
{
    public function __invoke(Invoice $invoice): Response
    {
        $this->authorize('view', $invoice);

        $invoice->load(['user', 'registration.event.venue', 'registration.items.contestant', 'registration.items.eventCategory', 'payments.method']);

        $fingerprint = DocumentVerificationController::invoiceFingerprint($invoice);
        $code = DocumentCode::generate(DocumentCode::TYPE_INVOICE, $invoice->id, $fingerprint);
        $verifyQr = base64_encode(
            QrCode::format('svg')->size(220)->margin(0)->errorCorrection('H')
                ->generate(DocumentCode::verifyUrl($code))
        );

        $pdf = Pdf::loadView('pdf.invoice', [
            'invoice'  => $invoice,
            'code'     => $code,
            'verifyQr' => $verifyQr,
        ])->setPaper('a4');

        return $pdf->stream('invoice-'.$code.'.pdf');
    }
}
