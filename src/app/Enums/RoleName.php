<?php

namespace App\Enums;

enum RoleName: string
{
    case SuperAdmin  = 'super-admin';
    case EoAdmin     = 'eo-admin';
    case Judge       = 'judge';
    case Participant = 'participant';
    case Handler     = 'handler';
    case Viewer      = 'viewer';

    public static function all(): array
    {
        return array_map(fn ($c) => $c->value, self::cases());
    }
}
