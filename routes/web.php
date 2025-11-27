<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ABCController;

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

Route::get('/user/{id?}',function($id=12){
   return $id;
});
Route::get('/cookie/set', [ABCController::class, 'setCookie']);
Route::get('/cookie/get', [ABCController::class, 'getCookie']);
Route::get('/cookie/delete', [ABCController::class, 'deleteCookie']);
Route::get('/form', [ABCController::class, 'form']);
Route::post('/store', [ABCController::class, 'store']);

