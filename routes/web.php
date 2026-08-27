<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaboratorioController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\MovimientoInventarioController; // Asegúrate de importar tu controlador

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Rutas para Laboratorios
Route::resource('laboratorios', LaboratorioController::class);

// Rutas para Categorias
Route::resource('categorias', CategoriaController::class);

// Rutas para Proveedores
Route::resource('proveedores', ProveedorController::class);

// Rutas para Medicamentos
Route::resource('medicamentos', MedicamentoController::class);

// *******************************************************************
// RUTAS PARA MOVIMIENTOS DE INVENTARIO
// Define las rutas específicas para entrada y salida PRIMERO
// para que no choquen con el resource genérico.
// *******************************************************************

// Ruta para mostrar el formulario de registro de ENTRADA
Route::get('movimientos-inventario/entrada', [MovimientoInventarioController::class, 'createEntrada'])->name('movimientos-inventario.createEntrada');
// Ruta para procesar el registro de ENTRADA
Route::post('movimientos-inventario/entrada', [MovimientoInventarioController::class, 'storeEntrada'])->name('movimientos-inventario.storeEntrada');

// Ruta para mostrar el formulario de registro de SALIDA
Route::get('movimientos-inventario/salida', [MovimientoInventarioController::class, 'createSalida'])->name('movimientos-inventario.createSalida');
// Ruta para procesar el registro de SALIDA
Route::post('movimientos-inventario/salida', [MovimientoInventarioController::class, 'storeSalida'])->name('movimientos-inventario.storeSalida');

// Ruta de recursos para Movimientos de Inventario, EXCLUYENDO 'show'
// Ya que 'entrada' y 'salida' son sub-rutas que se podrían confundir con un ID.
// Solo necesitas el 'index' para ver el historial de movimientos.
Route::resource('movimientos-inventario', MovimientoInventarioController::class)->only(['index']);
// Si necesitaras las otras operaciones, podrías excluirlas una por una o incluirlas.
// Ejemplo si necesitaras index y destroy: ->only(['index', 'destroy']);


// Si usas autenticación (Laravel Breeze, etc.), estas rutas podrían estar dentro de un middleware 'auth'
// Route::middleware(['auth'])->group(function () {
//     // ... tus rutas de resource y custom aquí ...
// });