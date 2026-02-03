<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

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
});

Route::get('/product-index', [ProductController::class,'index'])->name('products.index');

Route::post('/products-store', [ProductController::class,'store']);

Route::get('/product-edit/{id}', [ProductController::class,'edit']);

Route::delete('/products-image-remove', [ProductController::class,'removeImage']);

Route::post('/product-update/{id}', [ProductController::class,'update']);

Route::delete('/products-delete/{id}', [ProductController::class,'destroy']);

