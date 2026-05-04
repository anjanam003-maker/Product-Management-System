<?php
use App\Http\Controllers\Managmentcon;
use Illuminate\Support\Facades\Route;

Route::get('/', [Managmentcon::class, 'index']);

Route::get('/management',[Managmentcon::class,'index']);

Route::get('/management/add',[Managmentcon::class,'create']);

Route::post('/management/save',[Managmentcon::class,'store']);

Route::get('/management/{id}/edit',[Managmentcon::class,'edit']);

Route::put('/management/update/{id}', [Managmentcon::class,'update']);

Route::delete('/management/{id}/delete',[Managmentcon::class,'delete']);