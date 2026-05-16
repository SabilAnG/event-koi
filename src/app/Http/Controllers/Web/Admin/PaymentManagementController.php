<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\InvoiceStatus;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\Payment\PaymentSettlementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentManagementController extends Controller
{
    public function payments(Request $request): View
    {
        $payments = Payment::query()
            ->with(['invoice.user', 'method'])
            ->latest()
            ->paginate(20);
        return view('admin.payments.index', compact('payments'));
    }

    public function invoices(Request $request): View
    {
        $status = $request->input('status');
        $invoices = Invoice::query()
            ->with('user', 'registration.event')
            ->when($status, fn ($qb) => $qb->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();
        $statuses = collect(InvoiceStatus::cases());
        return view('admin.invoices.index', compact('invoices', 'statuses', 'status'));
    }

    public function markPaid(Request $request, Invoice $invoice, PaymentSettlementService $settlement): RedirectResponse
    {
        if (($invoice->status?->value ?? $invoice->status) === 'paid') {
            return back()->with('error', 'Invoice ini sudah lunas.');
        }

        // Pakai service yang sama dengan verifikasi bukti transfer →
        // konsisten: invoice paid + payment success + registrasi auto-approve + notif
        $settlement->settle($invoice, $request->user(), 'Ditandai lunas manual oleh admin via halaman Invoice.');

        return back()->with('success', 'Invoice ditandai lunas, registrasi disetujui & notifikasi terkirim ke peserta.');
    }
}
