<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('returns the weekly dashboard for an authenticated operator', function () {
    $operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    Sanctum::actingAs($operator);

    $this->getJson('/api/dashboard/weekly?start=2026-12-28')
        ->assertOk()
        ->assertJsonPath('semana', '2026-12-28')
        ->assertJsonStructure([
            'semana',
            'concretagens',
            'fonte',
        ]);
});

it('returns 422 when the weekly dashboard start date is invalid', function () {
    $operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    Sanctum::actingAs($operator);

    $this->getJson('/api/dashboard/weekly?start=28-12-2026')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['start']);
});
