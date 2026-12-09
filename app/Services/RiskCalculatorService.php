<?php

namespace App\Services;

use App\Models\WeatherForecast;

class RiskCalculatorService
{
    public function calculate(WeatherForecast $weatherForecast, iterable $riskRules): array
    {
        $totalScore = 0;
        $reasons = [];

        foreach ($riskRules as $riskRule) {
            $variable = $riskRule->variable;
            $threshold = $riskRule->threshold;
            $weight = $riskRule->weight;

            $value = $weatherForecast->$variable;

            if ($value === null) {
                continue;
            }

            $triggered = false;

            if ($variable === 'temp_min') {
                $triggered = $value < $threshold;
            } else {
                $triggered = $value > $threshold;
            }

            if ($triggered) {
                $totalScore += $weight;

                $reasons[] = [
                    'variable' => $variable,
                    'value' => $value,
                    'threshold' => $threshold,
                    'weight' => $weight,
                ];
            }
        }

        return [
            'score' => $totalScore,
            'reasons' => $reasons,
        ];
    }
}
