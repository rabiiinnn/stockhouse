<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\StockController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('customers', CustomerController::class)->except('show');
    Route::resource('sales', SaleController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('/products/{product}/stock', [StockController::class, 'index'])->name('products.stock.index');
    Route::post('/products/{product}/stock', [StockController::class, 'store'])->name('products.stock.store');
    Route::get('/sales/{sale}/invoice.pdf', [InvoiceController::class, 'download'])->name('sales.invoice.download');
    Route::post('/sales/{sale}/invoice/email', [InvoiceController::class, 'email'])->name('sales.invoice.email');
    Route::get('/reports/sales', SalesReportController::class)->middleware('role:manager')->name('reports.sales');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
