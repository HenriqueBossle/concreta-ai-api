<?php

namespace App\Enums;

enum ConcretingStatus: string
{
    case Scheduled = 'SCHEDULED'; // agendada
    case Rescheduled = 'RESCHEDULED'; // reagendada
    case Completed = 'COMPLETED';
}
