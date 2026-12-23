<?php

use App\Enums\UserRole;
use App\Models\RiskRule;
use App\Models\User;
use App\Policies\RiskRulePolicy;

it('allows admins and operators to view risk rules', function (UserRole $role) {
    $user = new User;
    $user->role = $role;
    $riskRule = new RiskRule;
    $policy = new RiskRulePolicy;

    expect($policy->viewAny($user))->toBeTrue();
    expect($policy->view($user, $riskRule))->toBeTrue();
})->with([
    'admin' => UserRole::ADMIN,
    'operator' => UserRole::OPERATOR,
]);

it('allows only admins to create, update, and delete risk rules', function (UserRole $role, bool $canManage) {
    $user = new User;
    $user->role = $role;
    $riskRule = new RiskRule;
    $policy = new RiskRulePolicy;

    expect($policy->create($user))->toBe($canManage);
    expect($policy->update($user, $riskRule))->toBe($canManage);
    expect($policy->delete($user, $riskRule))->toBe($canManage);
})->with([
    'admin' => [UserRole::ADMIN, true],
    'operator' => [UserRole::OPERATOR, false],
]);
