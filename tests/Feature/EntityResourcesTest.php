<?php

use App\Http\Resources\CommunicationResource;
use App\Http\Resources\ConcretingResource;
use App\Http\Resources\ConstructionResource;
use App\Http\Resources\RiskAssessmentResource;
use App\Http\Resources\RiskRuleResource;
use App\Http\Resources\UserResource;
use App\Http\Resources\WeatherForecastResource;
use App\Models\Communication;
use App\Models\Concreting;
use App\Models\Construction;
use App\Models\RiskAssessment;
use App\Models\RiskRule;
use App\Models\User;
use App\Models\WeatherForecast;

test('construction resource returns the public construction fields', function () {
    $construction = (new Construction)->forceFill([
        'id' => 1,
        'name' => 'Site A',
        'customer' => 'Customer A',
        'municipality_ibge' => '1234567',
        'tecnical_lead' => 'Engineer A',
    ]);

    $data = (new ConstructionResource($construction))->toArray(request());

    expect(array_keys($data))->toBe([
        'id',
        'name',
        'customer',
        'municipality_ibge',
        'tecnical_lead',
        'created_at',
        'updated_at',
    ])->and($data['name'])->toBe('Site A');
});

test('concreting resource returns its enum values and construction id', function () {
    $concreting = (new Concreting)->forceFill([
        'id' => 1,
        'construction_id' => 2,
        'date' => '2026-12-11',
        'shift' => 'MORNING',
        'volume_m3' => '12.50',
        'type' => 'Structural',
        'status' => 'SCHEDULED',
    ]);

    $data = (new ConcretingResource($concreting))->toArray(request());

    expect(array_keys($data))->toBe([
        'id',
        'construction_id',
        'date',
        'shift',
        'volume_m3',
        'type',
        'status',
        'created_at',
        'updated_at',
    ])->and($data['shift'])->toBe('MORNING')
        ->and($data['status'])->toBe('SCHEDULED');
});

test('risk rule resource returns its configuration fields', function () {
    $riskRule = (new RiskRule)->forceFill([
        'id' => 1,
        'variable' => 'rain',
        'threshold' => '10.00',
        'weight' => '2.00',
        'is_active' => true,
    ]);

    $data = (new RiskRuleResource($riskRule))->toArray(request());

    expect(array_keys($data))->toBe([
        'id',
        'variable',
        'threshold',
        'weight',
        'is_active',
        'created_at',
        'updated_at',
    ])->and($data['is_active'])->toBeTrue();
});

test('communication resource returns its enum values and concreting id', function () {
    $communication = (new Communication)->forceFill([
        'id' => 1,
        'concreting_id' => 2,
        'type' => 'CLIENT',
        'content' => 'Schedule update',
        'source' => 'AI',
        'generated_at' => '2026-12-11 10:00:00',
    ]);

    $data = (new CommunicationResource($communication))->toArray(request());

    expect(array_keys($data))->toBe([
        'id',
        'concreting_id',
        'type',
        'content',
        'source',
        'generated_at',
        'created_at',
        'updated_at',
    ])->and($data['type'])->toBe('CLIENT')
        ->and($data['source'])->toBe('AI');
});

test('risk assessment resource returns reasons and related ids', function () {
    $riskAssessment = (new RiskAssessment)->forceFill([
        'id' => 1,
        'concreting_id' => 2,
        'weather_forecast_id' => 3,
        'level' => 'HIGH',
        'score' => 8,
        'reasons' => ['Heavy rain'],
    ]);

    $data = (new RiskAssessmentResource($riskAssessment))->toArray(request());

    expect(array_keys($data))->toBe([
        'id',
        'concreting_id',
        'weather_forecast_id',
        'level',
        'score',
        'reasons',
        'created_at',
        'updated_at',
    ])->and($data['level'])->toBe('HIGH')
        ->and($data['reasons'])->toBe(['Heavy rain']);
});

test('weather forecast resource returns forecast fields and enum values', function () {
    $weatherForecast = (new WeatherForecast)->forceFill([
        'id' => 1,
        'municipality_ibge' => '1234567',
        'date' => '2026-12-11',
        'shift' => 'MORNING',
        'temp_max' => '30.0',
        'temp_min' => '20.0',
        'rain' => '5.0',
        'wind' => '12.0',
        'source' => 'INMET',
        'queried_at' => '2026-12-11 08:00:00',
    ]);

    $data = (new WeatherForecastResource($weatherForecast))->toArray(request());

    expect(array_keys($data))->toBe([
        'id',
        'municipality_ibge',
        'date',
        'shift',
        'temp_max',
        'temp_min',
        'rain',
        'wind',
        'source',
        'queried_at',
        'created_at',
        'updated_at',
    ])->and($data['shift'])->toBe('MORNING')
        ->and($data['source'])->toBe('INMET');
});

test('user resource does not expose credentials', function () {
    $user = (new User)->forceFill([
        'id' => 1,
        'name' => 'User A',
        'email' => 'user@example.com',
        'password' => 'hashed-password',
        'remember_token' => 'private-token',
    ]);

    $data = (new UserResource($user))->toArray(request());

    expect(array_keys($data))->toBe([
        'id',
        'name',
        'email',
        'role',
        'created_at',
        'updated_at',
    ])->and($data)->not->toHaveKeys(['password', 'remember_token']);
});
