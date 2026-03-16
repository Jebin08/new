<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// ── Public Auth Routes ─────────────────────────────────────────────────────
Route::get('/',       [AuthController::class, 'showLogin'])->name('login');
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// ── Protected Admin Routes (AdminAuth middleware applied) ──────────────────
Route::middleware('admin.auth')->group(function () {

    Route::get('/dashboard',                     [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Applicant CRUD
    Route::post('/applicants',                   [AdminController::class, 'store'])->name('applicants.store');
    Route::put('/applicants/{applicant}',        [AdminController::class, 'update'])->name('applicants.update');
    Route::delete('/applicants/{applicant}',     [AdminController::class, 'destroy'])->name('applicants.destroy');

    // District dropdown (AJAX)
    Route::get('/districts/{stateId}',           [AdminController::class, 'districts'])->name('districts.byState');
});




