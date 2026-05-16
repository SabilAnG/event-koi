<?php

namespace App\Enums;

enum JudgeRole: string
{
    case HeadJudge = 'head_judge';
    case Judge     = 'judge';
    case Observer  = 'observer';
}
