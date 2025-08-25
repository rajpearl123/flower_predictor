<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IrisController;


Route::get('/', function () {
    return view('welcome');
});



Route::get('/iris', [IrisController::class, 'index']);   
Route::post('/iris', [IrisController::class, 'predict'])->name('iris_predict'); 