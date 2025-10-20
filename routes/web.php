<?php

use App\Http\Controllers\FacilityController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);

Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('home');
})->name('home');


Route::prefix('ticket')->group(function () {
    Route::get('/', [TicketController::class, 'listTicket'])->name('ticket');
});

Route::prefix('promo')->group(function () {
    Route::get('/', [PromoController::class, 'listPromo'])->name('promo');
});


Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', action: [AuthController::class, 'dashboard'])->name('dashboard');

    Route::prefix('/payment')->middleware('checkRole:admin')->name('payment.')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('index');
        Route::get('/create', [PaymentController::class, 'create'])->name('create');
        Route::post('/store', [PaymentController::class, 'store'])->name('store');
        Route::get('edit/{id}', [PaymentController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [PaymentController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PaymentController::class, 'destroy'])->name('delete');
        Route::get('/export', action: [PaymentController::class, 'export'])->name('export');
        Route::get('/trash', [PaymentController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PaymentController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [PaymentController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/datatables', [PaymentController::class, 'datatables'])->name('datatables');
    });

    Route::prefix('/facility')->middleware('checkRole:admin')->name('facility.')->group(function () {
        Route::get('/', [FacilityController::class, 'index'])->name('index');
        Route::get('/create', [FacilityController::class, 'create'])->name('create');
        Route::post('/store', [FacilityController::class, 'store'])->name('store');
        Route::get('edit/{id}', [FacilityController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [FacilityController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [FacilityController::class, 'destroy'])->name('delete');
        Route::get('/export', action: [FacilityController::class, 'export'])->name('export');
        Route::get('/trash', [FacilityController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [FacilityController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [FacilityController::class, 'deletePermanent'])->name('delete_permanent');

    });

    Route::prefix('/promo')->middleware('checkRole:admin,staff')->name('promo.')->group(function () {
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('/create', [PromoController::class, 'create'])->name('create');
        Route::post('/store', [PromoController::class, 'store'])->name('store');
        Route::get('edit/{id}', [PromoController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [PromoController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PromoController::class, 'destroy'])->name('delete');
        Route::get('/export', action: [PromoController::class, 'export'])->name('export');
        Route::get('/trash', [PromoController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PromoController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [PromoController::class, 'deletePermanent'])->name('delete_permanent');


    });

    Route::prefix('/ticket')->middleware('checkRole:admin,staff')->name('ticket.')->group(function () {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::get('/create', [TicketController::class, 'create'])->name('create');
        Route::post('/store', [TicketController::class, 'store'])->name('store');
        Route::get('edit/{id}', [TicketController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [TicketController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [TicketController::class, 'destroy'])->name('delete');
        Route::get('/export', [TicketController::class, 'export'])->name('export');
        Route::get('/trash', [TicketController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [TicketController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [TicketController::class, 'deletePermanent'])->name('delete_permanent');

    });
});