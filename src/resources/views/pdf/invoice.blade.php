<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Invoice {{ $invoice->number }}</title>
<style>
    @page { margin: 0; }
    * { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #0f172a; box-sizing: border-box; }
    html, body { margin: 0; padding: 0; }
    .page { padding: 20mm 18mm 16mm; position: relative; }
    .wm { position: absolute; top: 0; left: 0; right: 0; bottom: 0; z-index: 0; overflow: hidden;
        color: rgba(225, 29, 72, 0.03); font-size: 30px; font-weight: bold; }
    .wm div { transform: rotate(-28deg); padding: 24px 0; white-space: nowrap; }
    .content { position: relative; z-index: 1; }
    .strip { height: 5px; background-image: linear-gradient(90deg, #e11d48, #f97316);
        border-radius: 3px; margin-bottom: 22px; }
    table { width: 100%; border-collapse: collapse; }
    .mark { display: inline-block; width: 30px; height: 30px; background: #0f172a; color: #fb7185;
        border-radius: 8px; text-align: center; line-height: 30px; font-size: 16px; font-weight: bold; }
    .brand { font-size: 15px; font-weight: bold; color: #0f172a; letter-spacing: 2px; }
    .meta { color: #94a3b8; font-size: 10px; margin-top: 3px; }
    .right { text-align: right; }
    .doc { font-size: 26px; font-weight: bold; color: #0f172a; letter-spacing: 1px; }
    .badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 9px;
        font-weight: bold; letter-spacing: 1.5px; margin-top: 6px; }
    .paid { background: #dcfce7; color: #166534; }
    .unpaid { background: #fef9c3; color: #854d0e; }
    .expired, .void { background: #fee2e2; color: #991b1b; }
    .lbl { font-size: 8.5px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1.5px; }
    .party td { vertical-align: top; padding-top: 24px; }
    .name { font-weight: bold; font-size: 13px; margin-top: 4px; }
    .muted { color: #64748b; margin-top: 2px; }
    .items { margin-top: 30px; }
    .items th { padding: 10px 4px; text-align: left; font-size: 8.5px; text-transform: uppercase;
        letter-spacing: 1.5px; color: #94a3b8; border-bottom: 2px solid #0f172a; }
    .items td { padding: 12px 4px; border-bottom: 1px solid #eef2f7; font-size: 11px; }
    .totals { width: 42%; margin-left: 58%; margin-top: 18px; }
    .totals td { padding: 7px 4px; color: #475569; }
    .totals .grand td { font-size: 16px; font-weight: bold; border-top: 2px solid #0f172a;
        color: #e11d48; padding-top: 12px; }
    .sec { margin-top: 34px; border: 1px solid #e5e7eb; border-radius: 14px; padding: 16px 18px; }
    .qr { width: 92px; height: 92px; }
    .code { font-size: 15px; font-weight: bold; color: #0f172a; letter-spacing: 1px; margin-top: 3px; }
    .foot { margin-top: 26px; color: #94a3b8; font-size: 9px; text-align: center;
        border-top: 1px dashed #cbd5e1; padding-top: 10px; }
</style>
</head>
<body>
<div class="page">
    <div class="wm">
        @for ($i = 0; $i < 9; $i++)
            <div>@for ($j = 0; $j < 6; $j++){{ config('app.name') }} &nbsp; @endfor</div>
        @endfor
    </div>
    <div class="content">
        <div class="strip"></div>
        <table>
            <tr>
                <td style="vertical-align:top;">
                    <span class="mark">&#127915;</span>
                    <span class="brand">&nbsp; {{ strtoupper(config('app.name')) }}</span>
                    <div class="meta">{{ optional($invoice->registration?->event?->venue)->name ?? 'Platform Event Koi Indonesia' }}</div>
                </td>
                <td class="right" style="vertical-align:top;">
                    <div class="doc">INVOICE</div>
                    <div class="meta">No. {{ $invoice->number }} &middot; {{ $invoice->created_at?->locale('id')->translatedFormat('d M Y') }}</div>
                    <span class="badge {{ $invoice->status->value ?? $invoice->status }}">{{ strtoupper($invoice->status->value ?? $invoice->status) }}</span>
                </td>
            </tr>
        </table>

        <table class="party">
            <tr>
                <td style="width:50%; padding-right:24px;">
                    <div class="lbl">Ditagihkan kepada</div>
                    <div class="name">{{ optional($invoice->user)->name }}</div>
                    <div class="muted">{{ optional($invoice->user)->email }}</div>
                    <div class="muted">{{ optional($invoice->user)->phone }}</div>
                </td>
                <td style="width:50%;">
                    <div class="lbl">Event</div>
                    <div class="name">{{ optional($invoice->registration?->event)->title }}</div>
                    <div class="muted">{{ optional($invoice->registration?->event)->start_date?->locale('id')->translatedFormat('d F Y') }}</div>
                </td>
            </tr>
        </table>

        <table class="items">
            <thead><tr><th>Koi</th><th>Kategori</th><th class="right">Biaya</th></tr></thead>
            <tbody>
                @foreach($invoice->registration?->items ?? [] as $it)
                    <tr>
                        <td style="font-weight:bold;">{{ optional($it->contestant)->name }}</td>
                        <td style="color:#64748b;">{{ optional($it->eventCategory)->name ?? '—' }}</td>
                        <td class="right">Rp {{ number_format($it->fee, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totals">
            <tr><td>Subtotal</td><td class="right">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td></tr>
            <tr><td>Diskon</td><td class="right">-Rp {{ number_format($invoice->discount, 0, ',', '.') }}</td></tr>
            <tr><td>Pajak</td><td class="right">Rp {{ number_format($invoice->tax, 0, ',', '.') }}</td></tr>
            <tr class="grand"><td>TOTAL</td><td class="right">Rp {{ number_format($invoice->total, 0, ',', '.') }}</td></tr>
        </table>

        <div class="sec">
            <table>
                <tr>
                    <td style="vertical-align:middle;">
                        <div class="lbl">Kode Verifikasi Dokumen</div>
                        <div class="code">{{ $code }}</div>
                        <div style="font-size:9px; color:#64748b; margin-top:8px;">
                            &#128274; Ditandatangani digital &amp; tidak dapat dipalsukan.<br>
                            Pindai QR atau buka {{ url('/verifikasi') }}/{{ $code }}
                        </div>
                    </td>
                    <td style="width:108px; text-align:right; vertical-align:middle;">
                        <img class="qr" src="data:image/svg+xml;base64,{{ $verifyQr }}" alt="QR">
                    </td>
                </tr>
            </table>
        </div>

        <div class="foot">
            Dibuat otomatis oleh sistem {{ config('app.name') }} pada {{ now()->locale('id')->translatedFormat('d M Y H:i') }} WIB &middot; Hubungi panitia jika ada pertanyaan.
        </div>
    </div>
</div>
</body>
</html>
