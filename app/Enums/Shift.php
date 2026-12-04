<?php

namespace App\Enums;

enum Shift: string
{
    case Dawn = 'DAWN';
    case Morning = 'MORNING';
    case Afternoon = 'AFTERNOON';
    case Night = 'NIGHT';
}
