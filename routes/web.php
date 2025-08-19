<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Masters\LabMasterController;
use App\Http\Controllers\Masters\YearMasterController;
use App\Http\Controllers\Masters\CropMasterController;
use App\Http\Controllers\Masters\CustomerMasterController;
// My routes 
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Route group for masters with auth middleware
Route::middleware(['auth'])->group(function () {
    Route::resource('lab-masters', LabMasterController::class);
    Route::resource('year-masters', YearMasterController::class)->only(['index','create','store']);
    Route::resource('crop-masters', CropMasterController::class)->only(['index','create','store']);
    Route::resource('customer-masters', CustomerMasterController::class)->only(['index','create','store']);
});
