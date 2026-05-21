<?php
use App\Http\Controllers\usercontroller;
use App\Http\Controllers\productcontroller;
use App\Http\Controllers\catogarycontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register',[usercontroller::class,'reg']);
Route::post('/register',[usercontroller::class,'save']);
Route::get('/login',[usercontroller::class,'loginpg']);
Route::post('/login',[usercontroller::class,'login']);
Route::post('/logout', [usercontroller::class, 'logout'])->name('logout');

Route::get('/products',[productcontroller::class,'index']);
Route::post('/products/save',[productcontroller::class,'store'])->name('products.store');
Route::get('/products/view/{id}',[productcontroller::class,'view']);
Route::put('/products/{id}/update',[productcontroller::class,'update'])->name('products.update');
Route::delete('/products/{id}/delete',[productcontroller::class,'delete']);

Route::get('/category',[catogarycontroller::class,'index']);
Route::post('/category/save',[catogarycontroller::class,'store'])->name('category.store');
Route::put('/category/{id}', [catogarycontroller::class, 'update'])->name('category.update');
Route::get('/category/{id}/delete', [catogarycontroller::class, 'delete']);