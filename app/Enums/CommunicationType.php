<?php

namespace App\Enums;

enum CommunicationType : string
{
    case Client = 'CLIENT';
    case Summary = 'SUMMARY'; //resumo
    case Checklist = 'CHECKLIST';
}
