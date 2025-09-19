<?php

use App\Http\Controllers\ImageController;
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

Route::get('/', function () {
    return view('welcome');
})->name('index');  

Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('index'); // O la ruta que desees después de cerrar sesión
})->name('logout');

Route::get('/registro', [ImageController::class, 'pagRegistro'])->name('registro');
Route::post('hacer-registro', [ImageController::class, 'create'])->name('hacer-registro');
Route::post('inicio', [ImageController::class, 'validar'])->name('acceso');
