<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('forbids an operator from accessing admin users', function () {
    $operator = User::factory()->create(['role' => UserRole::OPERATOR]);
    Sanctum::actingAs($operator);

    $this->getJson('/api/users')
        ->assertForbidden();
});

it('allows an admin to create a user', function () {
    $admin = User::factory()->create(['role' => UserRole::ADMIN]);
    Sanctum::actingAs($admin);

    $this->postJson('/api/users', [
        'name' => 'Admin 2',
        'email' => 'admin2@example.com',
        'password' => 'password123',
        'role' => UserRole::ADMIN->value,
    ])
        ->assertCreated()
        ->assertJsonPath('user.email', 'admin2@example.com');

    $this->assertDatabaseHas('users', [
        'email' => 'admin2@example.com',
        'role' => UserRole::ADMIN->value,
    ]);
});

it('returns 422 when creating a user with an invalid role', function () {
    $admin = User::factory()->create(['role' => UserRole::ADMIN]);
    Sanctum::actingAs($admin);

    $this->postJson('/api/users', [
        'name' => 'User',
        'email' => 'user@example.com',
        'password' => 'password123',
        'role' => 'INVALID',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['role']);
});

it('allows an admin to update a user role', function () {
    $admin = User::factory()->create(['role' => UserRole::ADMIN]);
    $user = User::factory()->create(['role' => UserRole::OPERATOR]);
    Sanctum::actingAs($admin);

    $this->putJson("/api/users/{$user->id}", [
        'role' => UserRole::ADMIN->value,
    ])
        ->assertOk()
        ->assertJsonPath('user.role', UserRole::ADMIN->value);

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'role' => UserRole::ADMIN->value,
    ]);
});

it('prevents an admin from deleting their own account', function () {
    $admin = User::factory()->create(['role' => UserRole::ADMIN]);
    Sanctum::actingAs($admin);

    $this->deleteJson("/api/users/{$admin->id}")
        ->assertForbidden()
        ->assertJson(['message' => 'Você não pode excluir sua própria conta.']);

    $this->assertModelExists($admin);
});
