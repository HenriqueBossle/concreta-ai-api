<?php

use App\Enums\UserRole;
use App\Models\Construction;
use App\Models\User;
use App\Policies\ConstructionPolicy;

it('allows admins and operators to read, create, and update constructions', function (UserRole $role) {
    $user = new User;
    $user->role = $role;
    $construction = new Construction;
    $policy = new ConstructionPolicy;

    expect($policy->viewAny($user))->toBeTrue();
    expect($policy->view($user, $construction))->toBeTrue();
    expect($policy->create($user))->toBeTrue();
    expect($policy->update($user, $construction))->toBeTrue();
})->with([
    'admin' => UserRole::ADMIN,
    'operator' => UserRole::OPERATOR,
]);

it('allows only admins to delete constructions', function (UserRole $role, bool $canDelete) {
    $user = new User;
    $user->role = $role;
    $construction = new Construction;

    expect((new ConstructionPolicy)->delete($user, $construction))->toBe($canDelete);
})->with([
    'admin' => [UserRole::ADMIN, true],
    'operator' => [UserRole::OPERATOR, false],
]);
