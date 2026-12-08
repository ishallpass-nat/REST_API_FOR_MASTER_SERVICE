<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ServiceController;

Route::get("/", [CustomerController::class, 'index']);

Route::middleware("auth")->group(function(){
        Route::get('/customers', [CustomerController::class, 'index'])
            ->middleware('can:view-customers')
            ->name('customers');

        Route::get('/customers/create', [CustomerController::class, 'create'])
            ->middleware('can:manage-customers')
            ->name('customers.create');

        Route::post('/customers/store', [CustomerController::class, 'store'])
            ->middleware('can:manage-customers')
            ->name('customers.store');

        Route::get('/customers/{id}', [CustomerController::class, 'show'])
            ->middleware('can:view-customers')
            ->name('customers.show');

        Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])
            ->middleware('can:manage-customers')
            ->name('customers.edit');

        Route::put('/customers/{id}', [CustomerController::class, 'update'])
            ->middleware('can:manage-customers')
            ->name('customers.update');

        Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])
            ->middleware('can:delete-customers')
            ->name('customers.delete');
        /*
        End customer route
        */

        /*
        Order route
        */

        Route::get('/orders', [OrderController::class, 'index'])
            ->middleware('can:view-orders')
            ->name('orders');

        Route::get('/orders/create', [OrderController::class, 'create'])
            ->middleware('can:manage-orders')
            ->name('orders.create');

        Route::post('/orders/store', [OrderController::class, 'store'])
            ->middleware('can:manage-orders')
            ->name('orders.store');

        Route::get('/orders/{id}', [OrderController::class, 'show'])
            ->middleware('can:view-orders')
            ->name('orders.show');

        Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])
            ->middleware('can:manage-orders')
            ->name('orders.edit');

        Route::post('/orders/{order}/approve', [OrderController::class, 'approve'])
            ->middleware('can:approve-order,order')
            ->name('orders.approve');

        Route::put('/orders/{id}', [OrderController::class, 'update'])
            ->middleware('can:manage-orders')
            ->name('orders.update');

        Route::delete('/orders/{id}', [OrderController::class, 'destroy'])
            ->middleware('can:delete-orders')
            ->name('orders.delete');

        /*
        End order route
        */

        /*
        Service route
        */

        Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard');


        Route::get('/services', [ServiceController::class, 'index'])
            ->middleware('can:view-services')
            ->name('services');

        Route::get('/services/create', [ServiceController::class, 'create'])
            ->middleware('can:manage-services')
            ->name('services.create');

        Route::post('/services/store', [ServiceController::class, 'store'])
            ->middleware('can:manage-services')
            ->name('services.store');

        Route::get('/services/{id}', [ServiceController::class, 'show'])
            ->middleware('can:view-services')
            ->name('services.show');

        Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])
            ->middleware('can:manage-services')
            ->name('services.edit');

        Route::put('/services/{id}', [ServiceController::class, 'update'])
            ->middleware('can:manage-services')
            ->name('services.update');

        Route::delete('/services/{id}', [ServiceController::class, 'destroy'])
            ->middleware('can:delete-services')
            ->name('services.delete');
        /*
        End service route
        */

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
