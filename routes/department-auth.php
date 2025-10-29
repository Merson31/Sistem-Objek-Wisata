<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Department\ProfileController;
use App\Http\Controllers\Department\ManageAdminController;
use App\Http\Controllers\Department\VisitReportController;
use App\Http\Controllers\Department\Auth\PasswordController;
use App\Http\Controllers\Department\RetributionReportController;
use App\Http\Controllers\Department\Auth\RegisteredUserController;
use App\Http\Controllers\Department\DashboardDepartmentController;
use App\Http\Controllers\Department\TouristAttractionAdminController;
use App\Http\Controllers\Department\Auth\AuthenticatedSessionController;

Route::middleware('guest:department')->prefix('department')->name('department.')->group(function () {
    // Route::get('register', [RegisteredUserController::class, 'create'])
    //     ->name('register');

    // Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth:department')->prefix('department')->name('department.')->group(function () {
    Route::get('/dashboard', [DashboardDepartmentController::class, 'index'])->middleware(['verified'])->name('dashboard');

    Route::get('/tourist-attraction', [TouristAttractionAdminController::class, 'index'])->name('tourist_attraction_admin.index');

    Route::get('/visit-report', [VisitReportController::class, 'index'])->name('visit_report.index');
    Route::get('/visit-report/export', [VisitReportController::class, 'exportVisitorDataReport'])->name('visit_report.export');

    Route::get('/retribution-report', [RetributionReportController::class, 'index'])->name('retribution_report.index');
    Route::post('/retribution-report/store', [RetributionReportController::class, 'store'])->name('retribution_report.store');
    Route::get('/retribution-report/export', [RetributionReportController::class, 'exportRevenueDataReport'])->name('retribution_report.export');

    Route::get('/manage-admin', [ManageAdminController::class, 'index'])->name('manage_admin.index');
    Route::post('/manage-admin/store', [ManageAdminController::class, 'store'])->name('manage_admin.store');
    Route::post('/manage-admin/verify/{id}', [ManageAdminController::class, 'verify'])->name('manage_admin.verify');
    Route::post('/manage-admin/activate/{id}', [ManageAdminController::class, 'activate'])->name('manage_admin.activate');
    Route::post('/manage-admin/deactivate/{id}', [ManageAdminController::class, 'deactivate'])->name('manage_admin.deactivate');
    Route::post('/manage-admin/{id}/update-status', [ManageAdminController::class, 'updateStatus'])->name('manage_admin.update_status');
    Route::get('/manage-admin/{id}/edit', [ManageAdminController::class, 'edit'])->name('manage_admin.edit');
    Route::put('/manage-admin/{id}', [ManageAdminController::class, 'update'])->name('manage_admin.update');
    Route::delete('/manage-admin/{id}', [ManageAdminController::class, 'destroy'])->name('manage_admin.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
 
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
