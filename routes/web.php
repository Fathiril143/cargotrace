<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IntegrationController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/track', [PublicTrackingController::class, 'index'])->name('public.track');
Route::get('/track/{shipmentNumber}', [PublicTrackingController::class, 'show'])->name('public.track.show');
Route::get('/receipt/{publicToken}', [PublicTrackingController::class, 'receipt'])->name('public.receipt');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
    Route::post('/demo/customer-login', [AuthController::class, 'demoCustomerLogin'])->middleware('throttle:10,1')->name('demo.customer-login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
    Route::get('/exceptions', [TrackingController::class, 'exceptions'])->name('exceptions.index');
    Route::get('/shipments/{shipment}/weather', [IntegrationController::class, 'weather'])->name('shipments.weather');
    Route::get('/locations/geocode', [IntegrationController::class, 'geocode'])->middleware('role:admin,operator')->name('locations.geocode');

    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/create', [ShipmentController::class, 'create'])->middleware('role:admin,operator')->name('shipments.create');
    Route::post('/shipments', [ShipmentController::class, 'store'])->middleware('role:admin,operator')->name('shipments.store');
    Route::get('/shipments/{shipment}/edit', [ShipmentController::class, 'edit'])->middleware('role:admin,operator')->name('shipments.edit');
    Route::patch('/shipments/{shipment}', [ShipmentController::class, 'update'])->middleware('role:admin,operator')->name('shipments.update');
    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])->middleware('role:admin')->name('shipments.destroy');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');
    Route::get('/shipments/{shipment}/receipt', [ShipmentController::class, 'receipt'])->name('shipments.receipt');
    Route::patch('/shipments/{shipment}/payment', [ShipmentController::class, 'confirmPayment'])->middleware('role:admin,operator')->name('shipments.payment.confirm');
    Route::patch('/shipments/{shipment}/status', [ShipmentController::class, 'transition'])->middleware('role:admin,operator')->name('shipments.transition');
    Route::post('/shipments/{shipment}/tracking', [ShipmentController::class, 'tracking'])->middleware('role:admin,operator')->name('shipments.tracking');
    Route::post('/shipments/{shipment}/exceptions', [ShipmentController::class, 'openException'])->middleware('role:admin,operator')->name('shipments.exceptions.store');
    Route::patch('/exceptions/{exception}', [ShipmentController::class, 'updateException'])->middleware('role:admin,operator')->name('shipments.exceptions.update');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('home');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'createUser'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
        Route::get('/carriers', [AdminController::class, 'carriers'])->name('carriers');
        Route::post('/carriers', [AdminController::class, 'createCarrier'])->name('carriers.store');
        Route::patch('/carriers/{carrier}/toggle', [AdminController::class, 'toggleCarrier'])->name('carriers.toggle');
        Route::get('/locations', [AdminController::class, 'locations'])->name('locations');
        Route::post('/locations', [AdminController::class, 'createLocation'])->name('locations.store');
        Route::get('/audit', [AdminController::class, 'audit'])->name('audit');
    });
    Route::middleware('role:operator')->get('/operator', fn () => redirect()->route('dashboard'))->name('operator.home');
    Route::middleware('role:customer')->get('/customer', fn () => redirect()->route('dashboard'))->name('customer.home');
});
