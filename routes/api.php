<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PaymentGatewayLimitController;
use App\Http\Controllers\PaymentGateway1CallbackController;
use App\Http\Controllers\PaymentGateway2CallbackController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('payments')->group(function () {
    Route::prefix('callback')->group(function () {
        Route::post('/gateway1', [PaymentGateway1CallbackController::class, 'gateway1Callback']);
        Route::post('/gateway2', [PaymentGateway2CallbackController::class, 'gateway2Callback']);
    });

    Route::prefix('limits')->group(function () {
        Route::get('{gateway}', [PaymentGatewayLimitController::class, 'getLimits']);
        Route::post('{gateway}', [PaymentGatewayLimitController::class, 'setLimit']);
    });
});