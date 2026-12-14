<?php

use App\Http\Controllers\AdvanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('simep.auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/projects/{projectId}', [ProjectController::class, 'show'])
        ->whereNumber('projectId')
        ->name('projects.show');
    Route::get('/projects/{projectId}/advances', [AdvanceController::class, 'index'])
        ->whereNumber('projectId')
        ->name('projects.advances.index');
    Route::get('/projects/{projectId}/report', [ReportController::class, 'show'])
        ->whereNumber('projectId')
        ->name('projects.report');
    Route::get('/projects/{projectId}/advances/{advanceId}/file', [AdvanceController::class, 'download'])
        ->whereNumber(['projectId', 'advanceId'])
        ->name('projects.advances.file');

    Route::middleware('simep.advance-editor')->group(function () {
        Route::get('/projects/{projectId}/advances/create', [AdvanceController::class, 'create'])
            ->whereNumber('projectId')
            ->name('projects.advances.create');
        Route::post('/projects/{projectId}/advances', [AdvanceController::class, 'store'])
            ->whereNumber('projectId')
            ->name('projects.advances.store');
        Route::post('/projects/{projectId}/advances/{advanceId}/delete', [AdvanceController::class, 'destroy'])
            ->whereNumber(['projectId', 'advanceId'])
            ->name('projects.advances.destroy');
    });
});
