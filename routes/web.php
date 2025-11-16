<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');

    Route::resource('todolist', App\Http\Controllers\TaskController::class)->except(['index']);
    Route::get('/dashboard', [App\Http\Controllers\TaskController::class, 'index'])->name('dashboard');
    Route::put('todolist/{task}/toggle', [App\Http\Controllers\TaskController::class, 'toggle'])->name('todolist.toggle');
});
