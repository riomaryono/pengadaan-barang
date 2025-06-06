<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->group(function() {
    Route::get('/invoice-amount/{id}', function($id) {
        $invoice = \App\Models\Invoice::findOrFail($id);
        return response()->json(['amount' => $invoice->grand_total]);
    });

    Route::get('/po-amount/{id}', function($id) {
        $po = \App\Models\PurchaseOrder::findOrFail($id);
        return response()->json(['amount' => $po->total_amount]);
    });
});
