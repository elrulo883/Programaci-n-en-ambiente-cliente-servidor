<?php
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MaquetaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// CRUD de productos
Route::resource('products', ProductController::class);
Route::resource('customers', CustomerController::class);
// Rutas de tu maqueta
Route::get('/maqueta', [MaquetaController::class, 'inicio']);
Route::get('/productos', [MaquetaController::class, 'productos']);
Route::get('/clientes', [MaquetaController::class, 'clientes']);
Route::get('/reportes', [MaquetaController::class, 'reportes']);
Route::get('/configuracion', [MaquetaController::class, 'configuracion']);Route::resource('customers', CustomerController::class);
