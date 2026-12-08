<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ServiceController;
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/customers', [CustomerController::class, 'index'])
        ->middleware('can:view-customers');

    Route::get('/customers/{customer}', [CustomerController::class, 'show'])
        ->middleware('can:view-customers');

    Route::post('/customers', [CustomerController::class, 'store'])
        ->middleware('can:manage-customers');

    Route::patch('/customers/{customer}', [CustomerController::class, 'update'])
        ->middleware('can:manage-customers');

    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
        ->middleware('can:delete-customers');

});

Route::apiResource('services', ServiceController::class);
