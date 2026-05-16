<?php

namespace App\Enums;

enum EventStatus: string
{
    case Draft     = 'draft';
    case Published = 'published';
    case Ongoing   = 'ongoing';
    case Finished  = 'finished';
    case Cancelled = 'cancelled';
}
