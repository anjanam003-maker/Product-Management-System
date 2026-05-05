<?php
use App\Http\Controllers\usercontroller;
use App\Http\Controllers\productcontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register',[usercontroller::class,'reg']);
Route::post('/register',[usercontroller::class,'save']);
Route::get('/login',[usercontroller::class,'loginpg']);
Route::post('/login',[usercontroller::class,'login']);

Route::get('/products',[productcontroller::class,'index']);
Route::post('/products/save',[productcontroller::class,'store'])->name('products.store');
Route::get('/products/view/{id}',[productcontroller::class,'view']);
Route::put('/products/update/{id}',[productcontroller::class,'update']);
Route::delete('/products/{id}/delete',[productcontroller::class,'delete']);
