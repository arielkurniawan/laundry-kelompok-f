<?php

use App\Http\Controllers\{CustomerController, ServiceController, OrderController, ProfileController};
use App\Models\{Customer, Order};
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/dashboard', function () {
    return view('dashboard', [
        'pelanggan'  => Customer::count(),
        'totalOrder' => Order::count(),
        'proses'     => Order::whereIn('status', ['Diterima', 'Dicuci'])->count(),
        'pendapatan' => Order::sum('total'),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('customers', CustomerController::class)->except('show');
    Route::resource('services', ServiceController::class)->except('show');
    Route::resource('orders', OrderController::class)->except(['edit', 'update']);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
});

require __DIR__.'/auth.php';