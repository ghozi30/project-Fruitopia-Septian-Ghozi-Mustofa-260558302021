<?php

use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\OrderManagement;
use App\Livewire\Admin\ProductManagement;
use App\Livewire\Admin\UserManagement;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Panel pengelolaan toko. Hanya bisa diakses oleh user dengan role admin.
|
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('dashboard', Dashboard::class)->name('dashboard');
        Route::get('products', ProductManagement::class)->name('products');
        Route::get('orders', OrderManagement::class)->name('orders');
        Route::get('users', UserManagement::class)->name('users');
    });
