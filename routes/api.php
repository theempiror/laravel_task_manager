<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use PHPUnit\Metadata\Group;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('tasks', App\Http\Controllers\Api\TaskApiController::class);
    Route::put('tasks/{task}/toggle', [App\Http\Controllers\Api\TaskApiController::class, 'toggle'])->name('tasks.toggle');
});