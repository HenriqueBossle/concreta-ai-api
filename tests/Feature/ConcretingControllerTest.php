<?php

use App\Enums\ConcretingStatus;
use App\Enums\Shift;
use App\Enums\UserRole;
use App\Models\Concreting;
use App\Models\Construction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('creates a concreting under a construction', function () {
    $operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    $construction = Construction::query()->create([
        'name' => 'Obra',
        'customer' => 'Cliente',
        'municipality_ibge' => '4314902',
        'tecnical_lead' => 'Responsavel',
    ]);
    Sanctum::actingAs($operator);

    $this->postJson("/api/constructions/{$construction->id}/concretings", [
        'date' => '2026-12-30',
        'shift' => Shift::Morning->value,
        'volume_m3' => 25.50,
        'type' => 'Laje',
        'status' => ConcretingStatus::Scheduled->value,
    ])
        ->assertCreated()
        ->assertJsonPath('construction_id', $construction->id)
        ->assertJsonPath('status', ConcretingStatus::Scheduled->value);

    $this->assertDatabaseHas('concretings', [
        'construction_id' => $construction->id,
        'date' => '2026-12-30 00:00:00',
        'shift' => Shift::Morning->value,
        'status' => ConcretingStatus::Scheduled->value,
    ]);
});

it('returns 422 for an invalid concreting enum', function () {
    $operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    $construction = Construction::query()->create([
        'name' => 'Obra',
        'customer' => 'Cliente',
        'municipality_ibge' => '4314902',
        'tecnical_lead' => 'Responsavel',
    ]);
    Sanctum::actingAs($operator);

    $this->postJson("/api/constructions/{$construction->id}/concretings", [
        'date' => '2026-12-30',
        'shift' => 'INVALID',
        'volume_m3' => 25,
        'type' => 'Laje',
        'status' => 'INVALID',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['shift', 'status']);
});

it('allows an operator to update a concreting', function () {
    $operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    $construction = Construction::query()->create([
        'name' => 'Obra',
        'customer' => 'Cliente',
        'municipality_ibge' => '4314902',
        'tecnical_lead' => 'Responsavel',
    ]);
    $concreting = Concreting::query()->create([
        'construction_id' => $construction->id,
        'date' => '2026-12-30',
        'shift' => Shift::Morning,
        'volume_m3' => 20,
        'type' => 'Laje',
        'status' => ConcretingStatus::Scheduled,
    ]);
    Sanctum::actingAs($operator);

    $this->putJson("/api/concretings/{$concreting->id}", [
        'status' => ConcretingStatus::Rescheduled->value,
    ])
        ->assertOk()
        ->assertJsonPath('data.status', ConcretingStatus::Rescheduled->value);

    $this->assertDatabaseHas('concretings', [
        'id' => $concreting->id,
        'status' => ConcretingStatus::Rescheduled->value,
    ]);
});

it('forbids an operator from deleting a concreting', function () {
    $operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    $construction = Construction::query()->create([
        'name' => 'Obra',
        'customer' => 'Cliente',
        'municipality_ibge' => '4314902',
        'tecnical_lead' => 'Responsavel',
    ]);
    $concreting = Concreting::query()->create([
        'construction_id' => $construction->id,
        'date' => '2026-12-30',
        'shift' => Shift::Morning,
        'volume_m3' => 20,
        'type' => 'Laje',
        'status' => ConcretingStatus::Scheduled,
    ]);
    Sanctum::actingAs($operator);

    $this->deleteJson("/api/concretings/{$concreting->id}")
        ->assertForbidden();

    $this->assertModelExists($concreting);
});

it('returns null rescheduling suggestion when no risk assessment exists', function () {
    $operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    $construction = Construction::query()->create([
        'name' => 'Obra',
        'customer' => 'Cliente',
        'municipality_ibge' => '4314902',
        'tecnical_lead' => 'Responsavel',
    ]);
    $concreting = Concreting::query()->create([
        'construction_id' => $construction->id,
        'date' => '2026-12-30',
        'shift' => Shift::Morning,
        'volume_m3' => 20,
        'type' => 'Laje',
        'status' => ConcretingStatus::Scheduled,
    ]);
    Sanctum::actingAs($operator);

    $response = $this->getJson("/api/concretings/{$concreting->id}/rescheduling-suggestion");

    $response->assertOk()
        ->assertExactJson([
            'message' => 'Nenhuma sugestão de reagendamento disponível.',
            'data' => null,
        ]);
});
