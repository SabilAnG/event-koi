<?php

namespace App\Http\Controllers\Web\Payment;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\Payment\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $service)
    {
    }

    public function show(Invoice $invoice): View
    {
        $this->authorize('view', $invoice);
        return view('payments.show', compact('invoice'));
    }

    public function pay(Invoice $invoice): RedirectResponse
    {
        $this->authorize('view', $invoice);
        $charge = $this->service->charge($invoice);
        if (! empty($charge['redirect_url'])) {
            return redirect()->away($charge['redirect_url']);
        }
        return back()->withErrors(['payment' => 'Gagal memulai pembayaran.']);
    }

    public function webhook(Request $request): JsonResponse
    {
        $payment = $this->service->handleWebhook($request->all());
        return response()->json(['ok' => (bool) $payment]);
    }

    public function status(Invoice $invoice): JsonResponse
    {
        $this->authorize('view', $invoice);

        // Cache 3 detik di Redis — reduce DB load saat polling massal
        $payload = \Illuminate\Support\Facades\Cache::remember(
            "invoice.status.{$invoice->id}",
            now()->addSeconds(3),
            function () use ($invoice) {
                $invoice->loadMissing('registration', 'payments');
                $latestPayment = $invoice->payments()->latest()->first();
                $regStatus = $invoice->registration?->status?->value ?? $invoice->registration?->status;

                return [
                    'invoice_status'      => $invoice->status?->value ?? $invoice->status,
                    'invoice_paid_at'     => $invoice->paid_at?->toIso8601String(),
                    'payment_status'      => $latestPayment?->status?->value ?? $latestPayment?->status,
                    'payment_verified_at' => $latestPayment?->verified_at?->toIso8601String(),
                    'payment_rejected'    => $latestPayment?->rejection_reason,
                    'registration_status' => $regStatus,
                    'registration_url'    => $invoice->registration ? route('registrations.show', $invoice->registration) : null,
                    'invoice_url'         => route('invoices.show', $invoice),
                ];
            }
        );

        return response()->json($payload)
            ->header('Cache-Control', 'private, max-age=3');
    }
}
