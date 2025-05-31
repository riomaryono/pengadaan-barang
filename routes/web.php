<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminMarketingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Auth::loginUsingId(1);
Route::get('/', function () {
  return (auth()->check()) ? redirect(route('dashboard.index')) : redirect(route('login'));
})->name('home');

Route::middleware('guest')->group(function(){
  Route::get('/login', [AuthController::class, 'login'])->name('login');
  Route::post('/login', [AuthController::class, 'cekLogin'])->name('login.store');
});

Route::middleware('auth')->group(function(){
  Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

  Route::get('/dashboard', DashboardController::class)->name('dashboard.index');
  Route::resource('/user', UserController::class);


  Route::prefix('/profile')->group(function(){
    Route::get('/show', [ProfileController::class, 'index'])->name('profile.show');
    Route::get('/editdata', [ProfileController::class, 'editdata'])->name('profile.editdata');
    Route::post('/editdata', [ProfileController::class, 'storeEditData'])->name('profile.editdata.update');
    Route::get('/editfoto', [ProfileController::class, 'editfoto'])->name('profile.editfoto');
    Route::post('/editfoto', [ProfileController::class, 'storeEditFoto'])->name('profile.editfoto.update');
  });

});

Route::middleware(['auth'])->prefix('sales')->name('sales.')->group(function () {
    Route::resource('orders', \App\Http\Controllers\SalesOrderController::class)->except(['destroy']);
    Route::post('orders/{order}/submit', [\App\Http\Controllers\SalesOrderController::class, 'submit'])->name('orders.submit');
    Route::post('orders/{order}/cancel', [\App\Http\Controllers\SalesOrderController::class, 'cancel'])->name('orders.cancel');
});

Route::middleware(['auth'])->prefix('admin-marketing')->name('admin_marketing.')->group(function () {
    // Verifikasi Stock
    Route::get('verify-stock', [AdminMarketingController::class, 'verifyStock'])->name('verify_stock');
    Route::get('process-verification/{order}', [AdminMarketingController::class, 'processVerification'])->name('process_verification');
    
    // Surat Jalan
    Route::get('delivery-orders/create/{order}', [AdminMarketingController::class, 'createDeliveryOrder'])->name('create_delivery_order');
    Route::post('delivery-orders/store/{order}', [AdminMarketingController::class, 'storeDeliveryOrder'])->name('store_delivery_order');
    Route::get('delivery-orders', [AdminMarketingController::class, 'deliveryOrders'])->name('delivery_orders.index');
    Route::get('delivery-orders/{deliveryOrder}', [AdminMarketingController::class, 'showDeliveryOrder'])->name('delivery_orders.show');
    
    // Purchase Request
    Route::get('purchase-requests/create/{order}', [AdminMarketingController::class, 'createPurchaseRequest'])->name('create_purchase_request');
    Route::post('purchase-requests/store/{order}', [AdminMarketingController::class, 'storePurchaseRequest'])->name('store_purchase_request');
    Route::get('purchase-requests', [AdminMarketingController::class, 'purchaseRequests'])->name('purchase_requests.index');
    Route::get('purchase-requests/{purchaseRequest}', [AdminMarketingController::class, 'showPurchaseRequest'])->name('purchase_requests.show');
    
    // Barang Masuk
    Route::get('incoming-products', [AdminMarketingController::class, 'incomingProducts'])->name('incoming_products');
    Route::post('process-incoming/{purchaseRequest}', [AdminMarketingController::class, 'processIncomingProducts'])->name('process_incoming');
    
    // Update Status Order
    Route::post('update-status/{order}/{status}', [AdminMarketingController::class, 'updateOrderStatus'])->name('update_order_status');
});
