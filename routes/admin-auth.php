<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\RevenueController;
use App\Http\Controllers\Admin\VisitorController;
use App\Http\Controllers\Admin\Auth\PasswordController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\ElectronicTicketController;
use App\Http\Controllers\Department\ManageAdminController;
use App\Http\Controllers\Admin\TouristAttractionController;
use App\Http\Controllers\Admin\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;

Route::middleware('guest:admin')->prefix('admin')->name('admin.')->group(function () {
    // Route::get('register', [RegisteredUserController::class, 'create'])
    //     ->name('register');

    // Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardAdminController::class, 'index'])->middleware(['verified'])->name('dashboard');
    Route::get('/dashboard/confirm/{id}', [DashboardAdminController::class, 'confirm'])->name('dashboard.confirm');
    Route::get('/dashboard/unValid/{id}', [DashboardAdminController::class, 'unValid'])->name('dashboard.unValid');

    Route::get('/manage-tourist-attraction', [TouristAttractionController::class, 'index'])->name('tourist_attraction.index');
    Route::post('/manage-tourist-attraction/store', [TouristAttractionController::class, 'store'])->name('tourist_attraction.store');
    Route::get('/manage-tourist-attraction/edit/{id}', [TouristAttractionController::class, 'edit'])->name('tourist_attraction.edit');
    Route::patch('/manage-tourist-attraction/update/{id}', [TouristAttractionController::class, 'update'])->name('tourist_attraction.update');

    Route::get('/manage-admin', [ManageAdminController::class, 'index'])->name('manage_admin.index');
    Route::post('/manage-admin/store', [ManageAdminController::class, 'store'])->name('manage_admin.store');
    Route::post('/manage-admin/verify/{id}', [ManageAdminController::class, 'verify'])->name('manage_admin.verify');
    Route::post('/manage-admin/activate/{id}', [ManageAdminController::class, 'activate'])->name('manage_admin.activate');
    Route::post('/manage-admin/deactivate/{id}', [ManageAdminController::class, 'deactivate'])->name('manage_admin.deactivate');
    Route::post('/manage-admin/{id}/update-status', [ManageAdminController::class, 'updateStatus'])->name('manage_admin.update_status');

    Route::get('/manage-electronic-ticket/index/', [ElectronicTicketController::class, 'index'])->name('electronic_ticket.index');
    Route::post('/manage-electronic-ticket/store', [ElectronicTicketController::class, 'store'])->name('electronic_ticket.store');
    Route::get('/manage-electronic-ticket/edit{id}', [ElectronicTicketController::class, 'edit'])->name('electronic_ticket.edit');
    Route::patch('/manage-electronic-ticket/update/{id}', [ElectronicTicketController::class, 'update'])->name('electronic_ticket.update');

    Route::get('/manage-electronic-ticket/order-ticket', [ElectronicTicketController::class, 'orderTicket'])->name('electronic_ticket.order_ticket');
    Route::get('/manage-electronic-ticket/confirm/{id}', [ElectronicTicketController::class, 'confirm'])->name('electronic_ticket.confirm');
    Route::get('/manage-electronic-ticket/unconfirm/{id}', [ElectronicTicketController::class, 'unconfirm'])->name('electronic_ticket.unconfirm');
    Route::get('/manage-electronic-ticket/unValid/{id}', [ElectronicTicketController::class, 'unValid'])->name('electronic_ticket.unValid');
    Route::get('manage-electronic-ticket/export', [ElectronicTicketController::class, 'export'])->name('electronic_ticket.export');

    Route::get('/manage-revenue/index/', [RevenueController::class, 'index'])->name('revenue.index');
    Route::get('/manage-revenue/revenue-data', [RevenueController::class, 'getRevenueDataAjax']);
    Route::get('/manage-revenue/revenue-data/export', [RevenueController::class, 'exportRevenueData'])->name('revenue.export');

    Route::get('/manage-visitor/index/', [VisitorController::class, 'index'])->name('visitor.index');
    Route::get('/manage-visitor/visitor-data', [VisitorController::class, 'getVisitorDataAjax']);
    Route::get('/manage-visitor/stats-by-country', [VisitorController::class, 'getVisitorStatsByCountryAjax']);
    Route::get('/manage-visitor/visitor-data/export', [VisitorController::class, 'exportVisitorData'])->name('visitor.export');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
 
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
