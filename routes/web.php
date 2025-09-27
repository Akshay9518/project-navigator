<?php

use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\ProjectNavigatorController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SubtaskController;
use App\Http\Controllers\TimelogController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () { return view('welcome'); });

Route::middleware(['auth'])->group(function () {
    Route::get('/', fn() => redirect()->route('navigator.index'))->name('dashboard');

    // Project Navigator landing (tabs: My Task / Sub Task)
    Route::get('/navigator', [ProjectNavigatorController::class, 'index'])->name('navigator.index');

    // Tasks
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // Subtasks
    Route::post('/subtasks', [SubtaskController::class, 'store'])->name('subtasks.store');
    Route::put('/subtasks/{subtask}', [SubtaskController::class, 'update'])->name('subtasks.update');
    Route::delete('/subtasks/{subtask}', [SubtaskController::class, 'destroy'])->name('subtasks.destroy');

    // Checklists
    Route::post('/checklists', [ChecklistController::class, 'store'])->name('checklists.store');
    Route::post('/checklists/items', [ChecklistController::class, 'addItem'])->name('checklists.items.store');
    Route::patch('/checklists/items/{item}/toggle', [ChecklistController::class, 'toggleItem'])->name('checklists.items.toggle');
    Route::delete('/checklists/{checklist}', [ChecklistController::class, 'destroyChecklist'])->name('checklists.destroy');
    Route::delete('/checklists/items/{item}', [ChecklistController::class, 'destroyItem'])->name('checklists.items.destroy');

    // Timelogs
    Route::post('/timelogs', [TimelogController::class, 'store'])->name('timelogs.store');
    Route::delete('/timelogs/{timelog}', [TimelogController::class, 'destroy'])->name('timelogs.destroy');

    Route::view('/profile', 'profile.profile')->name('profile.edit');
});

require __DIR__ . '/auth.php';
