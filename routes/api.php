<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use PHPUnit\Metadata\Group;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

route::post('login', [App\Http\Controllers\Api\Auth\SanctumTokenBasedModeController::class, 'login'])->name('api.login');
route::post('register', [App\Http\Controllers\Api\Auth\SanctumTokenBasedModeController::class, 'register'])->name('api.register');
route::get('logout', [App\Http\Controllers\Api\Auth\SanctumTokenBasedModeController::class, 'logout'])->middleware('auth:sanctum')->name('api.logout');


Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('tasks', App\Http\Controllers\Api\TaskApiController::class);
    Route::put('tasks/{task}/toggle', [App\Http\Controllers\Api\TaskApiController::class, 'toggle'])->name('tasks.toggle');
});