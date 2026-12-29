<?php

use App\Enums\RiskAssessmentLevel;
use App\Enums\Shift;
use App\Enums\WeatherForecastSource;
use App\Models\Concreting;
use App\Models\Construction;
use App\Models\RiskAssessment;
use App\Models\RiskRule;
use App\Models\WeatherForecast;
use App\Services\ReschedulingSuggestionService;
use App\Services\RiskCalculatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('does not suggest rescheduling for low risk concreting', function () {
    $construction = Construction::query()->create([
        'name' => 'Obra 1',
        'customer' => 'Cliente',
        'municipality_ibge' => '4314902',
        'tecnical_lead' => 'Responsavel',
    ]);

    $concreting = Concreting::query()->create([
        'construction_id' => $construction->id,
        'date' => '2026-12-28',
        'shift' => Shift::Morning,
        'volume_m3' => 10,
        'type' => 'Laje',
        'status' => 'SCHEDULED',
    ]);

    $forecast = createForecast($construction, '2026-12-21', Shift::Morning);
    $assessment = new RiskAssessment([
        'level' => RiskAssessmentLevel::Low,
        'score' => 2,
        'reasons' => [],
    ]);
    $assessment->concreting()->associate($concreting);
    $assessment->weatherForecast()->associate($forecast);
    $assessment->save();

    $service = new ReschedulingSuggestionService(new RiskCalculatorService);

    expect($service->suggest($concreting))->toBeNull();
});

it('suggests the next low-risk alternative forecast', function () {
    $this->travelTo('2026-12-20 09:00:00');

    $construction = Construction::query()->create([
        'name' => 'Obra 1',
        'customer' => 'Cliente',
        'municipality_ibge' => '4314902',
        'tecnical_lead' => 'Responsavel',
    ]);

    $concreting = Concreting::query()->create([
        'construction_id' => $construction->id,
        'date' => '2026-12-24',
        'shift' => Shift::Morning,
        'volume_m3' => 10,
        'type' => 'Laje',
        'status' => 'SCHEDULED',
    ]);

    $currentForecast = createForecast(
        $construction,
        '2026-12-28',
        Shift::Morning,
        rain: 20,
    );
    $alternativeForecast = createForecast(
        $construction,
        '2026-12-28',
        Shift::Afternoon,
        rain: 2,
    );
    createForecast(
        $construction,
        '2026-12-28',
        Shift::Night,
        rain: 0,
    );

    RiskRule::query()->create([
        'variable' => 'rain',
        'threshold' => 10,
        'weight' => 5,
        'is_active' => true,
    ]);

    $assessment = new RiskAssessment([
        'level' => RiskAssessmentLevel::High,
        'score' => 5,
        'reasons' => [],
    ]);
    $assessment->concreting()->associate($concreting);
    $assessment->weatherForecast()->associate($currentForecast);
    $assessment->save();

    $service = new ReschedulingSuggestionService(new RiskCalculatorService);

    expect($service->suggest($concreting))->toBe([
        'date' => '2026-12-28',
        'shift' => Shift::Afternoon->value,
        'score' => 0,
        'reasons' => [],
    ]);
});

it('does not suggest a forecast when no low-risk alternative exists', function () {
    $this->travelTo('2026-12-20 09:00:00');

    $construction = Construction::query()->create([
        'name' => 'Obra 1',
        'customer' => 'Cliente',
        'municipality_ibge' => '4314902',
        'tecnical_lead' => 'Responsavel',
    ]);

    $concreting = Concreting::query()->create([
        'construction_id' => $construction->id,
        'date' => '2026-12-24',
        'shift' => Shift::Morning,
        'volume_m3' => 10,
        'type' => 'Laje',
        'status' => 'SCHEDULED',
    ]);

    createForecast(
        $construction,
        '2026-12-28',
        Shift::Afternoon,
        rain: 20,
    );

    RiskRule::query()->create([
        'variable' => 'rain',
        'threshold' => 10,
        'weight' => 5,
        'is_active' => true,
    ]);

    $assessment = new RiskAssessment([
        'level' => RiskAssessmentLevel::High,
        'score' => 5,
        'reasons' => [],
    ]);
    $assessment->concreting()->associate($concreting);
    $assessment->weatherForecast()->associate(
        createForecast($construction, '2026-12-24', Shift::Morning, rain: 20)
    );
    $assessment->save();

    $service = new ReschedulingSuggestionService(new RiskCalculatorService);

    expect($service->suggest($concreting))->toBeNull();
});

function createForecast(
    Construction $construction,
    string $date,
    Shift $shift,
    float $rain = 0,
): WeatherForecast {
    return WeatherForecast::query()->create([
        'municipality_ibge' => $construction->municipality_ibge,
        'date' => $date,
        'shift' => $shift,
        'temp_max' => 30,
        'temp_min' => 15,
        'rain' => $rain,
        'wind' => 10,
        'source' => WeatherForecastSource::Inmet,
        'queried_at' => now(),
    ]);
}
