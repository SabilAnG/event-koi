<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Tiket {{ $code }}</title>
<style>
    @page { margin: 0; }
    * { font-family: 'DejaVu Sans', sans-serif; box-sizing: border-box; }
    html, body { margin: 0; padding: 0; }
    .page { position: absolute; top: 0; left: 0; width: 210mm; height: 148mm; overflow: hidden; background: #ffffff; }
    .wm { position: absolute; top: 0; left: 0; right: 0; bottom: 0; z-index: 0; overflow: hidden;
        color: rgba(225, 29, 72, 0.035); font-size: 28px; font-weight: bold; }
    .wm div { transform: rotate(-30deg); padding: 18px 0; white-space: nowrap; }
    .strip { position: absolute; top: 0; left: 0; right: 0; height: 6px;
        background-image: linear-gradient(90deg, #e11d48, #f97316); z-index: 2; }
    .rail { position: absolute; top: 6px; left: 0; bottom: 0; width: 9mm;
        background-image: linear-gradient(180deg, #e11d48, #be123c); z-index: 1; }
    .main { position: relative; z-index: 2; margin-left: 9mm; padding: 11mm 11mm 9mm; height: 100%; }
    .head { width: 100%; border-collapse: collapse; }
    .mark { display: inline-block; width: 26px; height: 26px; background: #0f172a; color: #fb7185;
        border-radius: 7px; text-align: center; line-height: 26px; font-size: 14px; font-weight: bold; }
    .brand { font-size: 13px; font-weight: bold; color: #0f172a; letter-spacing: 3px; }
    .kicker { font-size: 8.5px; color: #94a3b8; letter-spacing: 2px; text-transform: uppercase; }
    .pill { display: inline-block; background: #0f172a; color: #fb7185; border-radius: 999px;
        padding: 6px 14px; font-size: 11px; font-weight: bold; letter-spacing: 1px; }
    .evt { font-size: 23px; font-weight: bold; color: #0f172a; margin: 16px 0 2px; }
    .sub { font-size: 10.5px; color: #64748b; }
    .hr { border: 0; border-top: 1px solid #eef2f7; margin: 14px 0; }
    .grid { width: 100%; border-collapse: collapse; }
    .grid td { vertical-align: top; }
    .qbox { background: #fff1f2; border: 1px solid #fecdd3; border-radius: 12px; padding: 10px 22px; display: inline-block; }
    .qlbl { font-size: 8.5px; color: #be123c; letter-spacing: 2px; text-transform: uppercase; }
    .qnum { font-size: 42px; font-weight: bold; color: #e11d48; line-height: 1.05; }
    .lbl { font-size: 8px; color: #94a3b8; letter-spacing: 1.5px; text-transform: uppercase; margin-top: 12px; }
    .val { font-size: 13px; color: #0f172a; font-weight: bold; }
    .qrcard { border: 1px solid #e5e7eb; border-radius: 14px; padding: 12px; text-align: center; background: #fff; }
    .qr { width: 150px; height: 150px; }
    .qrcap { font-size: 7.5px; color: #94a3b8; margin-top: 5px; line-height: 1.4; }
    .codepill { margin-top: 10px; background: #0f172a; color: #fff; border-radius: 8px;
        padding: 8px 12px; font-size: 11px; letter-spacing: 1px; text-align: center; }
    .codepill b { color: #fb7185; }
    .foot { position: absolute; bottom: 7mm; left: calc(9mm + 11mm); right: 11mm;
        font-size: 8px; color: #94a3b8; border-top: 1px dashed #cbd5e1; padding-top: 7px; }
</style>
</head>
<body>
<div class="page">
    <div class="wm">
        @for ($i = 0; $i < 6; $i++)
            <div>@for ($j = 0; $j < 6; $j++){{ config('app.name') }} &middot; TIKET RESMI &nbsp; @endfor</div>
        @endfor
    </div>
    <div class="strip"></div>
    <div class="rail"></div>
    <div class="main">
        <table class="head">
            <tr>
                <td style="vertical-align:middle;">
                    <span class="mark">&#127915;</span>
                    <span class="brand">&nbsp; {{ strtoupper(config('app.name')) }}</span>
                    <div class="kicker" style="margin-top:6px;">Tiket Peserta Resmi</div>
                </td>
                <td style="text-align:right; vertical-align:middle;">
                    <span class="pill">{{ $code }}</span>
                </td>
            </tr>
        </table>

        <div class="evt">{{ optional($item->registration?->event)->title }}</div>
        <div class="sub">
            {{ optional($item->registration?->event?->venue)->name }},
            {{ optional($item->registration?->event?->venue)->city }}
            &nbsp;&middot;&nbsp;
            {{ optional($item->registration?->event)->start_date?->locale('id')->translatedFormat('d F Y') }}
        </div>

        <hr class="hr">

        <table class="grid">
            <tr>
                <td style="width:60%; padding-right:18px; vertical-align:top;">
                    <div class="qlbl" style="margin-bottom:5px;">Nomor Antrian</div>
                    <div class="qbox"><span class="qnum">{{ $item->queue_number ?? '—' }}</span></div>
                    <table style="width:100%; border-collapse:collapse;">
                        <tr>
                            <td style="width:50%;">
                                <div class="lbl">Koi</div>
                                <div class="val">{{ optional($item->contestant)->name }}</div>
                            </td>
                            <td style="width:50%;">
                                <div class="lbl">Kategori</div>
                                <div class="val">{{ optional($item->eventCategory)->name ?? '—' }}</div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="lbl">Breed &middot; Ukuran</div>
                                <div class="val">{{ optional($item->contestant)->breed }} &middot; {{ optional($item->contestant)->size_cm }} cm</div>
                            </td>
                            <td>
                                <div class="lbl">Pemilik</div>
                                <div class="val">{{ optional($item->registration?->user)->name }}</div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width:40%; vertical-align:top; text-align:center;">
                    <div class="qrcard">
                        <img class="qr" src="data:image/svg+xml;base64,{{ $verifyQr }}" alt="QR Verifikasi">
                        <div class="qrcap">Pindai di lokasi event untuk<br>CHECK-IN / tanda hadir otomatis</div>
                    </div>
                    <div class="codepill">KODE TIKET &nbsp;<b>{{ $code }}</b></div>
                </td>
            </tr>
        </table>

        <div class="foot">
            &#128274; Ditandatangani digital &amp; tidak dapat dipalsukan &middot;
            Verifikasi: {{ url('/verifikasi') }}/{{ $code }} &middot;
            Diterbitkan {{ now()->locale('id')->translatedFormat('d M Y H:i') }} WIB &middot;
            Tiket palsu/ganda ditolak saat check-in.
        </div>
    </div>
</div>
</body>
</html>
