<?php

namespace App\Enums;

enum WeatherForecastSource: string
{
    case Inmet = 'INMET';
    case OpenMeteo = 'OPEN_METEO';
}
