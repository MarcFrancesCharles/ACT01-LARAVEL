<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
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
    return view('prueba');
});
Route::post('/',[UserController::class,'store'])->name('usuarios');


Route::get('/{id}',[UserController::class,'show'])->name('usuarios-show');
Route::patch('/{id}',[UserController::class,'update'])->name('usuarios-update');
Route::delete('/{id}',[UserController::class,'delete'])->name('usuarios-delete');