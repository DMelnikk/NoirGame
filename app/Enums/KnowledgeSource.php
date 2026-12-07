<?php

namespace App\Enums;

enum KnowledgeSource: string
{
    case Witnessed = 'witnessed';
    case Heard = 'heard';
    case Participated = 'participated';
}
