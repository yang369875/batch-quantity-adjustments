<?php

use App\Http\Controllers\Api\AdjustmentReasonController;
use App\Http\Controllers\Api\BatchController;
use App\Http\Controllers\Api\InventoryAdjustmentController;
use Illuminate\Support\Facades\Route;

Route::get('/batches', [BatchController::class, 'index']);
Route::get('/adjustment-reasons', [AdjustmentReasonController::class, 'index']);

Route::post('/inventory-adjustments', [InventoryAdjustmentController::class, 'store']);
Route::get('/inventory-adjustments/{inventoryAdjustment}', [InventoryAdjustmentController::class, 'show']);
