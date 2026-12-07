<?php

namespace App\Enums;

enum InvestigationStatus: string
{
    case InProgress = 'in_progress';
    case Solved = 'solved';
    case Failed = 'failed';
}
