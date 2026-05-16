<?php

namespace App\Support;

use Illuminate\Support\Facades\URL;

/**
 * Sistem kode dokumen anti-pemalsuan.
 *
 * Format kode: {TYPE}-{YEAR}-{ID6}-{SIG8}
 *   contoh: TKT-2026-000151-7F3A9C2D
 *
 * SIG8 = 8 char pertama HMAC-SHA256(APP_KEY, "type|id|fingerprint").
 * Karena APP_KEY rahasia, tidak ada yang bisa membuat kode valid
 * tanpa tahu APP_KEY → dokumen tidak bisa dipalsukan.
 *
 * Fingerprint = data kritis dokumen (mis. owner+event+amount) supaya
 * mengubah isi dokumen membuat signature tidak cocok.
 */
class DocumentCode
{
    public const TYPE_TICKET      = 'TKT';
    public const TYPE_INVOICE     = 'INV';
    public const TYPE_CERTIFICATE = 'CRT';

    public static function generate(string $type, int|string $id, string $fingerprint): string
    {
        $year = now()->format('Y');
        $idPart = str_pad((string) $id, 6, '0', STR_PAD_LEFT);
        $sig = self::signature($type, $id, $fingerprint);

        return strtoupper("{$type}-{$year}-{$idPart}-{$sig}");
    }

    public static function signature(string $type, int|string $id, string $fingerprint): string
    {
        $payload = strtolower(trim("{$type}|{$id}|{$fingerprint}"));
        $hmac = hash_hmac('sha256', $payload, config('app.key'));
        return strtoupper(substr($hmac, 0, 8));
    }

    /**
     * Verifikasi apakah kode cocok dengan dokumen sebenarnya.
     */
    public static function verify(string $code, string $type, int|string $id, string $fingerprint): bool
    {
        $expected = self::generate($type, $id, $fingerprint);
        return hash_equals($expected, strtoupper(trim($code)));
    }

    /**
     * Parse "TKT-2026-000151-7F3A9C2D" → ['type'=>'TKT','id'=>151,'sig'=>'7F3A9C2D']
     */
    public static function parse(string $code): ?array
    {
        if (! preg_match('/^([A-Z]{3})-(\d{4})-(\d{6})-([A-F0-9]{8})$/i', trim($code), $m)) {
            return null;
        }
        return [
            'type' => strtoupper($m[1]),
            'year' => (int) $m[2],
            'id'   => (int) ltrim($m[3], '0') ?: 0,
            'sig'  => strtoupper($m[4]),
        ];
    }

    /**
     * URL publik untuk cek keaslian (dipakai di QR code).
     */
    public static function verifyUrl(string $code): string
    {
        return URL::to('/verifikasi/'.$code);
    }

    /**
     * URL check-in di lokasi event (dipakai di QR tiket). Scan = tandai hadir.
     */
    public static function checkinUrl(string $code): string
    {
        return URL::to('/checkin/'.$code);
    }
}
