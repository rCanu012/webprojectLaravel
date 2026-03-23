<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('auth.login');
Route::get('/login', [LoginController::class, 'login'])->name('auth.login');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

    Route::get('/projects/list', [ProjectController::class, 'index'])->middleware(['auth', 'verified'])->name('projects.list');
    Route::delete('/projects', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects/store', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{id}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{id}/update', [ProjectController::class, 'update'])->name('projects.update');
    Route::get('/projects/{id}/show', [ProjectController::class, 'show'])->name('projects.show');

    Route::get('/tickets/list', [TicketController::class, 'index'])->middleware(['auth', 'verified'])->name('tickets.list');
    Route::delete('/tickets', [TicketController::class, 'destroy'])->name('tickets.destroy');
    Route::get('/tickets/{id}/show', [TicketController::class, 'show'])->name('tickets.show');
    Route::put('/tickets/{id}/time_update', [TicketController::class, 'timeUpdate'])->name('tickets.time_update');
    Route::patch('/tickets/{id}/status', [TicketController::class, 'updateStatus'])->name('tickets.status_update');
    Route::get('/tickets/{id}/edit', [TicketController::class, 'edit'])->name('tickets.edit');
    Route::put('/tickets/{id}/update', [TicketController::class, 'update'])->name('tickets.update');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets/store', [TicketController::class, 'store'])->name('tickets.store');

    Route::get('/clients/list', [ClientController::class, 'index'])->middleware(['auth', 'verified'])->name('clients.list');
});

require __DIR__.'/auth.php';
