<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConcretingController;
use App\Http\Controllers\ConstructionController;
use App\Http\Controllers\ReschedulingSuggestionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WeeklyDashboardController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return response()->json(
            (new UserResource($request->user()))->resolve($request),
        );
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('role:admin')->group(function () {
        Route::apiResource('users', UserController::class);
    });

    Route::apiResource('constructions', ConstructionController::class)->except('create', 'edit');

    Route::get('/constructions/{construction}/concretings', [ConcretingController::class, 'index'])
        ->name('constructions.concretings.index');
    Route::post('/constructions/{construction}/concretings', [ConcretingController::class, 'store'])
        ->name('constructions.concretings.store');

    Route::apiResource('concretings', ConcretingController::class)
        ->except(['index', 'store', 'create', 'edit']);

    Route::get('/dashboard/weekly', WeeklyDashboardController::class)
        ->name('dashboard.weekly');
    Route::get('/concretings/{concreting}/rescheduling-suggestion', ReschedulingSuggestionController::class)
        ->name('concretings.rescheduling-suggestion');
});
