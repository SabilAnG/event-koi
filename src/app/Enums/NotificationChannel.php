<?php

namespace App\Enums;

enum NotificationChannel: string
{
    case Database = 'database';
    case Email    = 'email';
    case WhatsApp = 'whatsapp';
    case Sms      = 'sms';
    case Push     = 'push';
}
