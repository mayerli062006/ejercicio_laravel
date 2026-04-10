<?php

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

Route::get('/sumar/{num1}/{num2}', [App\Http\Controllers\OperacionesController::class, 'sumar']);
Route::get('/restar/{num1}/{num2}', [App\Http\Controllers\OperacionesController::class, 'restar']);
Route::get('/multiplicar/{num1}/{num2}', [App\Http\Controllers\OperacionesController::class, 'multiplicar']);
Route::get('/dividir/{num1}/{num2}', [App\Http\Controllers\OperacionesController::class, 'dividir']);
Route::get('/cuadrado/{lado}', [App\Http\Controllers\OperacionesController::class, 'cuadrado']);
Route::get('/rectangulo/{base}/{altura}', [App\Http\Controllers\OperacionesController::class, 'rectangulo']);
Route::get('/triangulo/{base}/{altura}', [App\Http\Controllers\OperacionesController::class, 'triangulo']);
Route::get('/paralelogramo/{base}/{altura}', [App\Http\Controllers\OperacionesController::class, 'paralelogramo']);
Route::get('/circulo/{radio}', [App\Http\Controllers\OperacionesController::class, 'circulo']);
Route::get('/trapecio/{a}/{b}/{altura}', [App\Http\Controllers\OperacionesController::class, 'trapecio']);
Route::get('/cuadratica/{a}/{b}/{c}', [App\Http\Controllers\OperacionesController::class, 'cuadratica']);

Route::get('/', function () {
    return view('welcome');
});
