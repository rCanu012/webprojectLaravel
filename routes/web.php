<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Projects\PListController;
use App\Http\Controllers\Admin\Tickets\TListController;
use App\Http\Controllers\Admin\Clients\CListController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('auth.login');
Route::get('/login', [LoginController::class, 'login'])->name('auth.login');
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/projects/list', [PListController::class, 'index'])->middleware(['auth', 'verified'])->name('projects.list');
Route::get('/tickets/list', [TListController::class, 'index'])->middleware(['auth', 'verified'])->name('tickets.list');
Route::get('/clients/list', [CListController::class, 'index'])->middleware(['auth', 'verified'])->name('clients.list');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
