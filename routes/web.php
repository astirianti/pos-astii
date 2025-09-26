<?php

use App\Http\Controllers\CustomersController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProductsController;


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

// categories routes
route::get('/category',[CategoriesController::class,'index'])->name('category.index');
route::get('/category/create',[CategoriesController::class,'create'])->name('category.create');
route::post('/category',[CategoriesController::class,'store'])->name('category.store');
route::get('/category/{id}/edit',[CategoriesController::class,'edit'])->name('category.edit');
route::put('/category/{id}',[CategoriesController::class,'update'])->name('category.update');
route::delete('/category/{id}',[CategoriesController::class,'destroy'])->name('category.destroy');

// castamers routes
route::get('/castamer',[CustomersController::class,'index'])->name('castamer.index');
route::get('/castamer/create',[CustomersController::class,'create'])->name('castamer.create');
route::post('/castamer',[CustomersController::class,'store'])->name('castamer.store');
route::get('/castamer/{id}/edit',[CustomersController::class,'edit'])->name('castamer.edit');
route::put('/castamer/{id}',[CustomersController::class,'update'])->name('castamer.update');
route::delete('/castamer/{id}',[CustomersController::class,'destroy'])->name('castamer.destroy');

// prducts routes
route::get('/products',[ProductsController::class,'index'])->name('products.index');
route::get('/products/create',[ProductsController::class,'create'])->name('products.create');
route::post('/products',[ProductsController::class,'store'])->name('products.store');