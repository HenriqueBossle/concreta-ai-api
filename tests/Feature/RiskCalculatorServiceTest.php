<?php

use App\Models\WeatherForecast;
use App\Models\RiskRule;
use App\Services\RiskCalculatorService;

it('calculates risk', function () {

    $weatherForecast = new WeatherForecast([
        'rain' => 12,
        'wind' => 40,
        'temp_max' => 30,
        'temp_min' => 15,
    ]);

    $riskRules = collect([
        new RiskRule([
            'variable' => 'rain',
            'threshold' => 10,
            'weight' => 5,
        ]),
        new RiskRule([
            'variable' => 'wind',
            'threshold' => 30,
            'weight' => 3,
        ]),
        new RiskRule([
            'variable' => 'temp_max',
            'threshold' => 40,
            'weight' => 1,
        ]),
        new RiskRule([
            'variable' => 'temp_min',
            'threshold' => 5,
            'weight' => 1,
        ]),

    ]);

    $service = new RiskCalculatorService();

    $result = $service->calculate($weatherForecast, $riskRules);

    expect($result['score'])->toBe(8.0)
        ->and($result['reasons'])->toHaveCount(2);
});