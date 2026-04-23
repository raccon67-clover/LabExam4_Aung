<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/management/create', [ManagementController::class, 'create'])->name('management.create');
Route::post('/management/store', [ManagementController::class, 'store'])->name('management.store');
Route::put('/management/update/{id}', [ManagementController::class, 'update'])->name('management.update');
Route::delete('/management/delete/{id}', [ManagementController::class, 'destroy'])->name('management.destroy');


Route::get('/order/create', [OrderController::class, 'create'])->name('order.create');
Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/index', [OrderController::class, 'index'])->name('order.index');
Route::get('/order/edit/{id}', [OrderController::class, 'edit'])->name('order.edit');
Route::put('/order/update/{id}', [OrderController::class, 'update'])->name('order.update');
Route::delete('/order/delete/{id}', [OrderController::class, 'destroy'])->name('order.delete');



Route::get('/payment/create', [PaymentController::class, 'create'])->name('payment.create');
Route::post('/payment/store', [PaymentController::class, 'store'])->name('payment.store');
Route::put('/payment/update/{id}', [PaymentController::class, 'update'])->name('payment.update');
Route::delete('/payment/delete/{id}', [PaymentController::class, 'destroy'])->name('payment.destroy');


require __DIR__.'/auth.php';
