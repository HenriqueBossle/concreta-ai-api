<?php

use App\Enums\UserRole;
use App\Models\Construction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('returns 401 for construction index without authentication', function () {
    $this->getJson('/api/constructions')
        ->assertUnauthorized();
});

it('creates a construction for an operator', function () {
    $operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    Sanctum::actingAs($operator);

    $this->postJson('/api/constructions', [
        'name' => 'Residencial Aurora',
        'customer' => 'Cliente Aurora',
        'municipality_ibge' => '4314902',
        'tecnical_lead' => 'Eng. Silva',
    ])
        ->assertCreated()
        ->assertJsonPath('name', 'Residencial Aurora');

    $this->assertDatabaseHas('constructions', [
        'name' => 'Residencial Aurora',
        'municipality_ibge' => '4314902',
    ]);
});

it('returns 422 when construction payload is missing required fields', function () {
    $operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    Sanctum::actingAs($operator);

    $this->postJson('/api/constructions', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'name',
            'customer',
            'municipality_ibge',
            'tecnical_lead',
        ]);
});

it('allows an operator to update a construction', function () {
    $operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    $construction = Construction::query()->create([
        'name' => 'Obra Antiga',
        'customer' => 'Cliente',
        'municipality_ibge' => '4314902',
        'tecnical_lead' => 'Responsavel',
    ]);
    Sanctum::actingAs($operator);

    $this->putJson("/api/constructions/{$construction->id}", [
        'name' => 'Obra Atualizada',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Obra Atualizada');

    $this->assertDatabaseHas('constructions', [
        'id' => $construction->id,
        'name' => 'Obra Atualizada',
    ]);
});

it('forbids an operator from deleting a construction', function () {
    $operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    $construction = Construction::query()->create([
        'name' => 'Obra',
        'customer' => 'Cliente',
        'municipality_ibge' => '4314902',
        'tecnical_lead' => 'Responsavel',
    ]);
    Sanctum::actingAs($operator);

    $this->deleteJson("/api/constructions/{$construction->id}")
        ->assertForbidden();

    $this->assertModelExists($construction);
});

it('allows an admin to delete a construction', function () {
    $admin = User::factory()->create(['role' => UserRole::ADMIN]);
    $construction = Construction::query()->create([
        'name' => 'Obra',
        'customer' => 'Cliente',
        'municipality_ibge' => '4314902',
        'tecnical_lead' => 'Responsavel',
    ]);
    Sanctum::actingAs($admin);

    $this->deleteJson("/api/constructions/{$construction->id}")
        ->assertNoContent();

    $this->assertModelMissing($construction);
});
