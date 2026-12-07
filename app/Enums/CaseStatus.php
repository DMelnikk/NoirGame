<?php

namespace App\Enums;

enum CaseStatus: string
{
    case Generating = 'generating';
    case Ready = 'ready';
    case Failed = 'failed';
}
