<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentationItemController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\HamletController;
use App\Http\Controllers\PublicComplaintController;
use App\Http\Controllers\ReportCategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicComplaintController::class, 'index'])->name('home');
Route::post('/pengaduan', [PublicComplaintController::class, 'store'])->name('complaints.store');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/reports/{report}/follow-ups', [FollowUpController::class, 'store'])
            ->name('reports.follow-ups.store');
        Route::patch('/reports/{report}/archive', [ReportController::class, 'archive'])
            ->name('reports.archive');
        Route::patch('/reports/{report}/restore', [ReportController::class, 'restore'])
            ->name('reports.restore');

        Route::resource('reports', ReportController::class)->except(['create', 'store']);
        Route::resource('follow-ups', FollowUpController::class)->except(['show']);

        Route::resource('hamlets', HamletController::class)->except(['show']);
        Route::resource('categories', ReportCategoryController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('documentations', DocumentationItemController::class)->except(['show']);
    });