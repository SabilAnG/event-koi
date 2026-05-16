<?php

namespace App\Enums;

enum UserStatus: string
{
    case Pending   = 'pending';
    case Active    = 'active';
    case Suspended = 'suspended';
    case Banned    = 'banned';

    public function label(): string
    {
        return match ($this) {
            self::Pending   => 'Menunggu verifikasi',
            self::Active    => 'Aktif',
            self::Suspended => 'Ditangguhkan',
            self::Banned    => 'Diblokir',
        };
    }
}
