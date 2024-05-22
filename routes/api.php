<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\WidgetController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SuccessController;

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

Route::get('/', [WidgetController::class, 'index'])->name('home');

Route::prefix('success')
     ->controller(SuccessController::class)
     ->group(function () {
         Route::post('{orderId}/confirm', 'index')->name('order.confirm')->middleware('logging');
         //Route::get('{orderId}/confirm', 'index')->name('order.confirm')->middleware('logging');
         Route::get('{orderId}', 'show')->name('order.show');
         Route::get('{orderId}/voucher', 'get')->name('order.get');
     });

Route::prefix('organization')
    ->controller(OrganizationController::class)
    ->group(function () {
        Route::get('', 'index');
        Route::get('{code}', 'show');
    });

Route::controller(ResourceController::class)->prefix('resource')->group(function () {
    Route::get('', 'index')->name('search');
    Route::get('{code}', 'show')->name('view');
});

Route::controller(OrderController::class)->prefix('order')->group(function () {
    Route::post('', 'create');
});
