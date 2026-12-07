<?php

namespace App\Enums;

enum ClueType: string
{
    case Physical = 'physical';
    case Document = 'document';
    case Testimony = 'testimony';
}
