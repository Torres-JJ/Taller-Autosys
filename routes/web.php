<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Solo usuarios logueados pueden entrar aquí
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::resource('customers', CustomerController::class);
    Route::resource('vehicles', VehicleController::class);
   Route::resource('orders', OrderController::class);
   Route::resource('products', ProductController::class);
   Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reporte-descargar', [ReportController::class, 'generatePDF'])->name('reports.pdf');
});

