<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminMarketingController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GMController;
use App\Http\Controllers\PurchasingController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProductController;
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

  Route::resource('customers', CustomerController::class);

  Route::resource('/user', UserController::class);

  Route::get('/sales/orders/{order}/print', [SalesOrderController::class, 'print'])->name('sales.orders.print');

  Route::resource('vendors', VendorController::class);
  Route::resource('products', ProductController::class);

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
    Route::get('/admin/delivery-orders/{deliveryOrder}/pdf/view', [AdminMarketingController::class, 'showDeliveryOrderPdf'])
        ->name('delivery_orders.pdf_view');

    Route::get('sales-history', [AdminMarketingController::class, 'salesHistory'])->name('sales.history');
    Route::get('sales-history/print', [AdminMarketingController::class, 'printSalesHistory'])->name('sales.history.print');
    
    // Purchase Request
    Route::get('purchase-requests/create/{order}', [AdminMarketingController::class, 'createPurchaseRequest'])->name('create_purchase_request');
    Route::post('purchase-requests/store/{order}', [AdminMarketingController::class, 'storePurchaseRequest'])->name('store_purchase_request');
    Route::get('purchase-requests', [AdminMarketingController::class, 'purchaseRequests'])->name('purchase_requests.index');
    Route::get('purchase-requests/{purchaseRequest}', [AdminMarketingController::class, 'showPurchaseRequest'])->name('purchase_requests.show');
    
    // Barang Masuk
   
    Route::post('process-incoming/{purchaseRequest}', [AdminMarketingController::class, 'processIncomingProducts'])->name('process_incoming');
    
    // Update Status Order
    Route::post('update-status/{order}/{status}', [AdminMarketingController::class, 'updateOrderStatus'])->name('update_order_status');
});

Route::middleware(['auth'])->prefix('warehouse')->name('warehouse.')->group(function () {
    // Dashboard & Surat Jalan
    Route::get('/', [WarehouseController::class, 'index'])->name('index');
    Route::post('prepare/{deliveryOrder}', [WarehouseController::class, 'prepareDelivery'])->name('prepare');
    Route::post('ship/{deliveryOrder}', [WarehouseController::class, 'shipDelivery'])->name('ship');
    Route::patch('deliver/{deliveryOrder}', [WarehouseController::class, 'deliverToCustomer'])->name('deliver');
    Route::get('orders', [PurchasingController::class, 'orders'])->name('orders');

    // Barang Masuk
    Route::get('incoming/create', [WarehouseController::class, 'createIncoming'])->name('incoming.create');
    Route::post('incoming/store', [WarehouseController::class, 'storeIncoming'])->name('incoming.store');
     Route::get('incoming-products', [AdminMarketingController::class, 'incomingProducts'])->name('incoming_products');

    // Riwayat Inventory
    Route::get('logs', [WarehouseController::class, 'inventoryLogs'])->name('logs');
});

Route::middleware(['auth'])->prefix('gm')->name('gm.')->group(function () {
    // Dashboard
    Route::get('/', [GMController::class, 'dashboard'])->name('dashboard');

    // Purchase Request Approval
    Route::get('purchase-requests', [GMController::class, 'purchaseRequests'])->name('purchase_requests');
    Route::post('approve-pr/{purchaseRequest}', [GMController::class, 'approvePurchaseRequest'])->name('approve_pr');

    // Reports
    Route::get('sales-report', [GMController::class, 'salesReport'])->name('sales_report');
    Route::get('sales-history', [GMController::class, 'salesHistory'])->name('sales.history');
    Route::get('sales-history/print', [GMController::class, 'printSalesHistory'])->name('sales.history.print');
    Route::get('inventory-report', [GMController::class, 'inventoryReport'])->name('inventory_report');
});

Route::middleware(['auth'])->prefix('purchasing')->name('purchasing.')->group(function () {
    // Purchase Requests
    Route::get('/', [PurchasingController::class, 'index'])->name('index');
    Route::get('create/{purchaseRequest}', [PurchasingController::class, 'create'])->name('create');
    Route::post('store/{purchaseRequest}', [PurchasingController::class, 'store'])->name('store');

    // Purchase Orders
    Route::get('orders', [PurchasingController::class, 'orders'])->name('orders');
    Route::get('orders/{purchaseOrder}', [PurchasingController::class, 'show'])->name('orders.show');
    Route::get('print/{purchaseOrder}', [PurchasingController::class, 'print'])->name('orders.print');

    Route::put('orders/{purchaseOrder}/status', [PurchasingController::class, 'updateStatus'])
        ->name('orders.update-status');
});


Route::prefix('finance')->name('finance.')->middleware(['auth'])->group(function () {
    // Invoice
    Route::get('/invoices', [FinanceController::class, 'allinvoices'])->name('invoices');
    Route::get('/invoices/{invoice}', [FinanceController::class, 'showInvoice'])->name('invoices.show');
    Route::get('/invoices/{invoice}/print', [FinanceController::class, 'printInvoice'])->name('invoices.print');
    Route::get('/invoices/create/{deliveryOrder}', [FinanceController::class, 'createInvoice'])->name('invoices.create');
    Route::post('/invoices/create/{deliveryOrder}', [FinanceController::class, 'storeInvoice'])->name('invoices.store');


    Route::get('sales-history', [FinanceController::class, 'salesHistory'])->name('sales.history');
    Route::get('sales-history/print', [FinanceController::class, 'printSalesHistory'])->name('sales.history.print');


    // Pembayaran
    Route::get('/payments', [FinanceController::class, 'payments'])->name('payments.index');
    Route::get('/payments/create', [FinanceController::class, 'createPayment'])->name('payments.create');
    Route::post('/payments/store', [FinanceController::class, 'storePayment'])->name('payments.store');

    // Laporan
    Route::get('/reports', [FinanceController::class, 'reports'])->name('reports');

    Route::get('delivery-orders', [FinanceController::class, 'deliveryOrders'])->name('delivery_orders');
    Route::get('delivery-orders/{deliveryOrder}/accept', [FinanceController::class, 'acceptDeliveryOrder'])->name('delivery_orders.accept');
    
    // Invoice
    Route::post('invoices/store/{deliveryOrder}', [FinanceController::class, 'storeInvoice'])->name('invoices.store');
});
