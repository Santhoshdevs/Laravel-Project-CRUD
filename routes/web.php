<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\workController;
Route::get('/work', function () {
    return view('welcome');
});
Route::get("/work",[workController::class,'create']);
Route::post("/store",[workController::class,'store']);
Route::get("/show",[workController::class,'show']);
 

Route::get('/edit/{id}',[workController::class,'edit']);
Route::post('/edit/{id}',[workController::class,'update']);
Route::get('/delete/{id}',[workController::class,'delete']);