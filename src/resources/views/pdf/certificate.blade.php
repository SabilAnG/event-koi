<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Sertifikat {{ $code }}</title>
<style>
    @page { margin: 0; }
    * { font-family: 'DejaVu Sans', sans-serif; box-sizing: border-box; }
    html, body { margin: 0; padding: 0; }
    .page { position: absolute; top: 0; left: 0; width: 297mm; height: 210mm;
        overflow: hidden; background: #ffffff; }
    .wm { position: absolute; top: 0; left: 0; right: 0; bottom: 0; z-index: 0; overflow: hidden;
        color: rgba(225, 29, 72, 0.03); font-size: 30px; font-weight: bold; }
    .wm div { transform: rotate(-30deg); padding: 22px 0; white-space: nowrap; }
    .frame { position: absolute; top: 9mm; left: 9mm; right: 9mm; bottom: 9mm;
        border: 1px solid #e5e7eb; z-index: 1; }
    .bartop { position: absolute; top: 9mm; left: 9mm; right: 9mm; height: 6px;
        background-image: linear-gradient(90deg, #e11d48, #f97316); z-index: 2; }
    .cnr { position: absolute; width: 46px; height: 46px; border: 2px solid #e11d48; z-index: 2; }
    .tl { top: 9mm; left: 9mm; border-right: 0; border-bottom: 0; }
    .tr { top: 9mm; right: 9mm; border-left: 0; border-bottom: 0; }
    .bl { bottom: 9mm; left: 9mm; border-right: 0; border-top: 0; }
    .br { bottom: 9mm; right: 9mm; border-left: 0; border-top: 0; }
    .seal { position: absolute; right: 36mm; top: 50%; margin-top: -110px;
        opacity: 0.045; font-size: 220px; color: #e11d48; font-weight: bold; z-index: 0; }
    .main { position: absolute; top: 20mm; left: 24mm; right: 24mm; z-index: 3; text-align: center; }
    .mark { display: inline-block; width: 30px; height: 30px; background: #0f172a; color: #fb7185;
        border-radius: 8px; text-align: center; line-height: 30px; font-size: 16px; font-weight: bold; vertical-align: middle; }
    .brand { font-size: 16px; font-weight: bold; color: #0f172a; letter-spacing: 4px; vertical-align: middle; }
    .kicker { font-size: 11px; color: #94a3b8; text-transform: uppercase; letter-spacing: 7px; margin: 14px 0; }
    .title { font-size: 44px; font-weight: bold; color: #0f172a; letter-spacing: 1px; margin: 6px 0; }
    .award { display: inline-block; background-image: linear-gradient(90deg, #e11d48, #f97316);
        color: #fff; padding: 7px 26px; border-radius: 999px; font-weight: bold;
        letter-spacing: 2px; font-size: 12px; margin: 10px 0; }
    .to { font-size: 14px; color: #64748b; margin: 16px 0 4px; }
    .name { font-size: 40px; font-weight: bold; color: #e11d48; display: inline-block;
        padding: 0 40px 10px; border-bottom: 2px solid #fecdd3; margin: 6px 0; }
    .desc { font-size: 14px; color: #475569; line-height: 1.7; margin: 18px auto 0; max-width: 200mm; }
    .desc b { color: #0f172a; }
    .score { display: inline-block; margin-top: 16px; background: #fff1f2; border: 1px solid #fecdd3;
        border-radius: 999px; padding: 7px 22px; font-size: 13px; color: #be123c; }
    .score b { color: #e11d48; font-size: 15px; }
    .bottom { position: absolute; bottom: 22mm; left: 24mm; right: 24mm; z-index: 3; }
    .bt { width: 100%; border-collapse: collapse; }
    .sig { text-align: center; font-size: 12px; color: #64748b; width: 33%; vertical-align: bottom; }
    .sig .ln { border-top: 1px solid #94a3b8; margin: 40px 28px 8px; }
    .sig .role { font-weight: bold; color: #0f172a; font-size: 12px; }
    .qc { width: 34%; text-align: center; vertical-align: bottom; }
    .qrcard { display: inline-block; border: 1px solid #e5e7eb; border-radius: 12px; padding: 8px; background: #fff; }
    .qr { width: 86px; height: 86px; }
    .qcap { font-size: 7.5px; color: #94a3b8; margin-top: 4px; }
    .codepill { display: inline-block; margin-top: 8px; background: #0f172a; color: #fff;
        border-radius: 8px; padding: 7px 14px; font-size: 11px; letter-spacing: 1px; }
    .codepill b { color: #fb7185; }
    .foot { position: absolute; bottom: 13mm; left: 0; right: 0; text-align: center;
        font-size: 8.5px; color: #94a3b8; z-index: 3; }
</style>
</head>
<body>
@php
    $rank = (int) $ranking->rank;
    $medal = match ($rank) { 1 => '&#129351;', 2 => '&#129352;', 3 => '&#129353;', default => '&#127941;' };
@endphp
<div class="page">
    <div class="wm">
        @for ($i = 0; $i < 6; $i++)
            <div>@for ($j = 0; $j < 5; $j++){{ config('app.name') }} &middot; SERTIFIKAT RESMI &nbsp; @endfor</div>
        @endfor
    </div>
    <div class="frame"></div>
    <div class="bartop"></div>
    <div class="cnr tl"></div><div class="cnr tr"></div><div class="cnr bl"></div><div class="cnr br"></div>
    <div class="seal">{!! $medal !!}</div>

    <div class="main">
        <span class="mark">&#127915;</span>
        <span class="brand">&nbsp; {{ strtoupper(config('app.name')) }}</span>
        <div class="kicker">Sertifikat Penghargaan</div>
        <div class="title">Certificate of Achievement</div>

        @if ($ranking->award)
            <div class="award">{{ strtoupper($ranking->award) }}</div>
        @endif

        <div class="to">Dengan bangga diberikan kepada</div>
        <div class="name">{{ $ranking->registrationItem?->contestant?->owner?->name ?? 'Peserta' }}</div>

        <div class="desc">
            Atas pencapaian <b>Peringkat #{{ $rank }}</b> pada kategori
            <b>{{ $ranking->category?->name ?? '&mdash;' }}</b>
            dengan koi <b>{{ $ranking->registrationItem?->contestant?->name ?? '&mdash;' }}</b>
            di ajang <b>{{ $ranking->event?->title }}</b>,
            {{ $ranking->event?->venue?->name ?? 'TBA' }}{{ $ranking->event?->venue?->city ? ', '.$ranking->event->venue->city : '' }}
            pada {{ optional($ranking->event?->start_date)->locale('id')->translatedFormat('d F Y') }}.
        </div>

        <div class="score">Total Skor &nbsp;<b>{{ number_format($ranking->total_score, 2) }}</b></div>
    </div>

    <div class="bottom">
        <table class="bt">
            <tr>
                <td class="sig">
                    <div class="ln"></div>
                    <div class="role">Head Judge</div>
                    <div>Bersertifikat Internasional</div>
                </td>
                <td class="qc">
                    <div class="qrcard">
                        <img class="qr" src="data:image/svg+xml;base64,{{ $verifyQr }}" alt="QR Verifikasi">
                    </div>
                    <div class="qcap">Pindai untuk verifikasi keaslian</div>
                    <div class="codepill">KODE &nbsp;<b>{{ $code }}</b></div>
                </td>
                <td class="sig">
                    <div class="ln"></div>
                    <div class="role">Event Organizer</div>
                    <div>{{ config('app.name') }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="foot">
        &#128274; Ditandatangani secara digital &amp; tidak dapat dipalsukan &middot;
        Verifikasi di {{ url('/verifikasi') }}/{{ $code }} &middot;
        Diterbitkan {{ now()->locale('id')->translatedFormat('d F Y H:i') }} WIB
    </div>
</div>
</body>
</html>
