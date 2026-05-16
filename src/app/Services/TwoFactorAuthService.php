<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorAuthService
{
    public function __construct(protected Google2FA $g2fa) {}

    public function generateSecret(User $user): string
    {
        $secret = $this->g2fa->generateSecretKey(32);
        $user->forceFill([
            'two_factor_secret' => Crypt::encryptString($secret),
        ])->save();
        return $secret;
    }

    public function getSecret(User $user): ?string
    {
        if (! $user->two_factor_secret) return null;
        try {
            return Crypt::decryptString($user->two_factor_secret);
        } catch (\Throwable) {
            return null;
        }
    }

    public function qrCodeUrl(User $user, string $secret): string
    {
        $issuer = config('app.name');
        $label  = "{$issuer}:{$user->email}";
        return $this->g2fa->getQRCodeUrl($issuer, $label, $secret);
    }

    public function verify(User $user, string $code): bool
    {
        $secret = $this->getSecret($user);
        if (! $secret) return false;
        return $this->g2fa->verifyKey($secret, $code, 1);
    }

    public function confirm(User $user): array
    {
        $codes = collect(range(1, 8))->map(fn () => Str::upper(Str::random(4).'-'.Str::random(4)))->all();
        $user->forceFill([
            'two_factor_recovery_codes' => Crypt::encryptString(json_encode($codes)),
            'two_factor_confirmed_at'   => now(),
        ])->save();
        return $codes;
    }

    public function getRecoveryCodes(User $user): array
    {
        if (! $user->two_factor_recovery_codes) return [];
        try {
            return json_decode(Crypt::decryptString($user->two_factor_recovery_codes), true) ?? [];
        } catch (\Throwable) {
            return [];
        }
    }

    public function useRecoveryCode(User $user, string $code): bool
    {
        $codes = $this->getRecoveryCodes($user);
        $key = array_search(strtoupper(trim($code)), array_map('strtoupper', $codes), true);
        if ($key === false) return false;
        unset($codes[$key]);
        $user->forceFill([
            'two_factor_recovery_codes' => Crypt::encryptString(json_encode(array_values($codes))),
        ])->save();
        return true;
    }

    public function disable(User $user): void
    {
        $user->forceFill([
            'two_factor_secret'         => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at'   => null,
        ])->save();
    }

    public function isEnabled(User $user): bool
    {
        return $user->two_factor_confirmed_at !== null;
    }
}
