<?php

use App\Http\Controllers\Admin\AssignmentController;
use App\Http\Controllers\Admin\MonthlyNoteController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ReportGenerationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'))->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/archive', [ArchiveController::class, 'index'])->name('archive');
    Route::get('/projects/{project}/reports/{year}/{month}', [ProjectReportController::class, 'show'])
        ->name('projects.reports.show');

    // Optional (kept from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:admin'])->group(function () {
    // Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::post('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::post('/users/{user}/delete', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Projects
    Route::get('/projects', [AdminProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [AdminProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [AdminProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [AdminProjectController::class, 'edit'])->name('projects.edit');
    Route::post('/projects/{project}', [AdminProjectController::class, 'update'])->name('projects.update');
    Route::post('/projects/{project}/delete', [AdminProjectController::class, 'destroy'])->name('projects.destroy');

    // Assignments
    Route::get('/assignments', [AssignmentController::class, 'edit'])->name('assignments.edit');
    Route::post('/assignments', [AssignmentController::class, 'update'])->name('assignments.update');

    // Manual report generation
    Route::get('/reports/generate', [ReportGenerationController::class, 'create'])->name('reports.create');
    Route::post('/reports/generate', [ReportGenerationController::class, 'store'])->name('reports.store');

    // Monthly notes
    Route::get('/notes', [MonthlyNoteController::class, 'index'])->name('notes.index');
    Route::get('/notes/create', [MonthlyNoteController::class, 'create'])->name('notes.create');
    Route::post('/notes', [MonthlyNoteController::class, 'store'])->name('notes.store');
    Route::get('/notes/{monthlyNote}/edit', [MonthlyNoteController::class, 'edit'])->name('notes.edit');
    Route::post('/notes/{monthlyNote}', [MonthlyNoteController::class, 'update'])->name('notes.update');
    Route::post('/notes/{monthlyNote}/delete', [MonthlyNoteController::class, 'destroy'])->name('notes.destroy');
});

require __DIR__.'/auth.php';
