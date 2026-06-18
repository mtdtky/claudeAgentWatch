<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjectController::class, 'index']);
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/projects/{project}/events', [ProjectController::class, 'events'])->name('projects.events');

Route::prefix('api')->group(function () {
    Route::post('/hooks', [\App\Http\Controllers\Api\HookController::class, 'store']);
    Route::get('/projects/{project}/tasks', [ProjectController::class, 'tasks']);
    Route::get('/projects/{project}/issues', [ProjectController::class, 'issues']);
});
