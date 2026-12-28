<?php

use App\Http\Controllers\ConcretingController;
use App\Http\Controllers\ConstructionController;
use App\Http\Controllers\ReschedulingSuggestionController;
use App\Http\Controllers\WeeklyDashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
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
