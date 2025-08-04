<?php

use App\Models\Wallet;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Select2AjaxController;
use App\Http\Controllers\TopUpHistoryController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketInspectorController;
use App\Http\Controllers\TicketPricingController;
use App\Http\Controllers\WalletTransactionController;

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
require __DIR__.'/auth.php';


Route::middleware('auth:admin_user')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('changepassword', [PasswordController::class, 'index'])->name('changepassword.index');

    Route::resource('adminuser',AdminUserController::class);
    Route::get('adminusersDatatable', [AdminUserController::class, 'adminusersDatatable'])->name('adminusersDatatable');

    Route::resource('user',UserController::class);
    Route::get('usersDatatable', [UserController::class, 'usersDatatable'])->name('usersDatatable');




    Route::resource('station',StationController::class);
    Route::get('stationDatatable', [StationController::class, 'stationDatatable'])->name('stationDatatable');

    Route::resource('route',RouteController::class);
    Route::get('routeDatatable', [RouteController::class, 'routeDatatable'])->name('routeDatatable');



    Route::prefix('select2-ajax')->name('select2ajax.')->group(function () {
        Route::get('wallet', [Select2AjaxController::class,'wallet'])->name('wallet');
        Route::get('station', [Select2AjaxController::class,'station'])->name('station');
    });


});

Route::middleware(['auth:admin_user','verified'])->group(function () {
    Route::get('/',[DashboardController::class,'index'])->name('dashboard');
});

