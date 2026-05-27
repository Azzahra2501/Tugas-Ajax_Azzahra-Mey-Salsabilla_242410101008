<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [TaskController::class, 'index'])
        ->name('dashboard');

    Route::post('/tasks', [TaskController::class, 'store']);

    Route::put('/tasks/{id}', [TaskController::class, 'update']);

    Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);

    Route::put('/tasks/toggle/{id}', [TaskController::class, 'toggle']);

    Route::get('/tasks/search', [TaskController::class, 'search']);

    Route::get('/tasks/filter/{status}', [TaskController::class, 'filter']);
});

Route::get('/profile', function () {
    return "Profile Page";
})->name('profile.edit');

require __DIR__.'/auth.php';