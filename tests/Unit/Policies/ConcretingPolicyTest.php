<?php

use App\Enums\UserRole;
use App\Models\Concreting;
use App\Models\User;
use App\Policies\ConcretingPolicy;

it('allows admins and operators to read, create, and update concretings', function (UserRole $role) {
    $user = new User;
    $user->role = $role;
    $concreting = new Concreting;
    $policy = new ConcretingPolicy;

    expect($policy->viewAny($user))->toBeTrue();
    expect($policy->view($user, $concreting))->toBeTrue();
    expect($policy->create($user))->toBeTrue();
    expect($policy->update($user, $concreting))->toBeTrue();
})->with([
    'admin' => UserRole::ADMIN,
    'operator' => UserRole::OPERATOR,
]);

it('allows only admins to delete concretings', function (UserRole $role, bool $canDelete) {
    $user = new User;
    $user->role = $role;
    $concreting = new Concreting;

    expect((new ConcretingPolicy)->delete($user, $concreting))->toBe($canDelete);
})->with([
    'admin' => [UserRole::ADMIN, true],
    'operator' => [UserRole::OPERATOR, false],
]);
