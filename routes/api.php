<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\MainController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/check', function () {
    return 'wink';
});  
Route::post('/register',[AccountController::class,'register']);
Route::post('/login',[AccountController::class,'login']);
Route::post('/debts/guest',[MainController::class,'debts_guest']);

Route::group(['middleware' => 'auth:sanctum'], function () {


Route::get('/debts/list',[MainController::class,'debts_list']);
Route::post('/debts/add',[MainController::class,'debts_add']);
Route::post('/logout',[AccountController::class,'logout']);



});





               
