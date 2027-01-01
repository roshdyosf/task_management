<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'index'])->middleware(['auth'])->name('home');

Route::middleware('throttle:60,1')->group(function (): void {
    Route::prefix('projects')->name('projects.')->group(function (): void {
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/{project}', [ProjectController::class, 'show'])->name('show');
        Route::post('/', [ProjectController::class, 'store'])->name('store');
        Route::patch('/{project}', [ProjectController::class, 'update'])->name('update');
        Route::delete('/{project}', [ProjectController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('tasks')->name('tasks.')->group(function (): void {
        Route::post('/', [TaskController::class, 'store'])->name('store');
        Route::patch('/{task}', [TaskController::class, 'update'])->name('update');
        Route::delete('/{task}', [TaskController::class, 'destroy'])->name('destroy');
        Route::post('/reorder', [TaskController::class, 'reorder'])->name('reorder');
    });
});
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', '/')->name('dashboard');
});

require __DIR__ . '/settings.php';
