<?php

use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\RegisterController;
use App\Http\Controllers\ServiceproviderController;
// use App\Http\Controllers\API\ApiAuthController;

// this are public api's 
Route::post('/login', [RegisterController::class, 'login']);
Route::post('/register', [RegisterController::class, 'register']);
Route::middleware('auth:sanctum')->get('/profile', [AuthController::class, 'profile']);
// Route::middleware('auth:sanctum')->get('/service-provider', [ServiceproviderController::class, 'myProvider']);
Route::get('/service-provider', [ServiceproviderController::class, 'index']);
Route::get('/archakas', [ServiceproviderController::class, 'apiList']);
Route::post('/archakas', [ServiceproviderController::class, 'apiStore']);


//// this is protected by an private by using the sanctum //////
Route::middleware('auth:sanctum')->group(function () {

    // Route::get('/service-provider', [ServiceproviderController::class, 'index']);
    Route::post('/service-provider', [ServiceproviderController::class, 'store']);

});
