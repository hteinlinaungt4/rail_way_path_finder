<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\UserPortal\AuthController;
use App\Http\Controllers\Api\UserPortal\BuyTicketController;
use App\Http\Controllers\Api\UserPortal\TicketController;
use App\Http\Controllers\Api\UserPortal\ProfileController;
use App\Http\Controllers\Api\UserPortal\TicketPricingController;
use App\Http\Controllers\Api\UserPortal\TopUpHistoryController;
use App\Http\Controllers\Api\UserPortal\WalletTransactionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('register',[AuthController::class,'register']);
Route::post('login',[AuthController::class,'login']);
Route::post('two-step-verification',[AuthController::class,'twoStepVerification']);
Route::post('two-step-verification-resend',[AuthController::class,'resendOtp']);


Route::middleware('auth:user_api','verified')->group(function(){
    Route::get('profile',[ProfileController::class,'profile']);
    Route::post('logout',[AuthController::class,'logout']);
    Route::post('change-password',[AuthController::class,'changePassword']);
});
