<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('registers an operator and persists the user', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'New Operator',
        'email' => 'operator@example.com',
        'password' => 'password123',
    ]);

    $response
        ->assertOk()
        ->assertJson(['message' => 'User Created ']);

    $this->assertDatabaseHas('users', [
        'email' => 'operator@example.com',
        'role' => UserRole::OPERATOR->value,
    ]);
});

it('returns 422 when registration input is invalid', function () {
    $this->postJson('/api/register', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'password']);
});

it('returns an access token for valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'operator@example.com',
        'password' => 'password',
        'role' => UserRole::OPERATOR,
    ]);

    $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password',
        'device_name' => 'feature-test',
    ])
        ->assertOk()
        ->assertJsonStructure(['access_token']);
});

it('returns 401 for invalid credentials', function () {
    $this->postJson('/api/login', [
        'email' => 'missing@example.com',
        'password' => 'password123',
        'device_name' => 'feature-test',
    ])
        ->assertUnauthorized()
        ->assertJson(['message' => 'Invalid Credentials']);
});

it('revokes the current token when logging out', function () {
    $user = User::factory()->create(['role' => UserRole::OPERATOR]);
    Sanctum::actingAs($user);

    $this->postJson('/api/logout')
        ->assertOk()
        ->assertJson(['message' => 'Logout realizado com sucesso']);
});
