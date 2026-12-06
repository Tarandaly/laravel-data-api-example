<?php

use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'index'])->name('shop');
Route::post('/customers', [ShopController::class, 'storeCustomer'])->name('customers.store');
