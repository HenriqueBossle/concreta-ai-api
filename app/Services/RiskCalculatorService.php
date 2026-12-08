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

            if ($value > $threshold) {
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
