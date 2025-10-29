<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QRCodeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProfileController;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Http\Controllers\BuyTicketController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketOrderController;
use App\Http\Controllers\TouristDetailController;
use App\Http\Controllers\Admin\TouristAttractionController;

// Route::get('/', HomeController::class)->name('home');

// Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/tourist-attractions/detail/{id}', [TouristDetailController::class, 'index'])->name('tourist_detail.index');

Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/attraction/{id}', [HomeController::class, 'getAttractionData'])->name('home.attraction.data');
    Route::post('/buy-ticket/{id}', [HomeController::class, 'store'])->name('home.buy_ticket.store');

    Route::get('/tourist-attraction/detail/buy-ticket/{id}', [BuyTicketController::class, 'index'])->name('buy_ticket.index');
    Route::post('/tourist-attraction/detail/buy-ticket/store/{attractionId}', [BuyTicketController::class, 'store'])->name('buy_ticket.store');

    Route::get('/tourist-attraction/detail/buy-ticket/ticket-order/{id}', [TicketOrderController::class, 'index'])->name('ticket_order.index');
    Route::post('/ticket-orders/{id}/upload-receipt', [TicketOrderController::class, 'uploadPaymentReceipt'])->name('ticket_order.upload.payment');
    Route::delete('/payment-receipt/delete/{id}', [TicketOrderController::class, 'deletePaymentReceipt'])->name('ticket_order.delete.payment');
    Route::post('/ticket-orders/{id}/update-status', [TicketOrderController::class, 'updatePaymentStatus'])->name('ticket_order.update_status');

    Route::get('/ticket/{id}', [TicketController::class, 'index'])->name('ticket.index');
    Route::get('/my-tickets', [TicketController::class, 'allTicket'])->name('ticket.my_ticket');
    Route::delete('/ticket-order/delete/{id}', [TicketController::class, 'destroy'])->name('ticket.my_ticket.delete');

    Route::get('/download-ticket/{id}', [TicketController::class, 'downloadTicket'])->name('ticket.download');
    Route::get('/download-ticket', [TicketController::class, 'viewDownload']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/admin-auth.php';
require __DIR__.'/department-auth.php';
