<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\IntegrationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', fn (Request $request) => response()->json(['data' => $request->user()]));
    Route::get('/integrations/geocode', [IntegrationController::class, 'geocode'])->middleware('role:admin,operator');
    Route::get('/integrations/weather/{shipment}', [IntegrationController::class, 'weather']);

    Route::get('/shipments', [ShipmentController::class, 'index']);
    Route::post('/shipments', [ShipmentController::class, 'store'])->middleware('role:admin,operator');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show']);
    Route::match(['put', 'patch'], '/shipments/{shipment}', [ShipmentController::class, 'update'])->middleware('role:admin,operator');
    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])->middleware('role:admin');
    Route::get('/shipments/{shipment}/tracking', [ShipmentController::class, 'tracking']);
    Route::post('/shipments/{shipment}/tracking', [ShipmentController::class, 'addTracking'])->middleware('role:admin,operator');
    Route::get('/shipments/{shipment}/exceptions', [ShipmentController::class, 'exceptions']);
    Route::post('/shipments/{shipment}/exceptions', [ShipmentController::class, 'addException'])->middleware('role:admin,operator');
    Route::patch('/exceptions/{exception}', [ShipmentController::class, 'updateException'])->middleware('role:admin,operator');

    Route::get('/carriers', [ShipmentController::class, 'carriers']);
    Route::post('/carriers', [ShipmentController::class, 'addCarrier'])->middleware('role:admin');
    Route::get('/locations', [ShipmentController::class, 'locations']);
    Route::post('/locations', [ShipmentController::class, 'addLocation'])->middleware('role:admin');
});
