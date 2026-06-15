<?php

use App\Http\Controllers\BoothController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\ExhibitorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

Route::resource('exhibitions', ExhibitionController::class);
Route::resource('booths', BoothController::class);
Route::resource('exhibitors', ExhibitorController::class);
