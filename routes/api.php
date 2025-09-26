<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;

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


Route::group(['prefix' => 'auth'], function ($router) {

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::group(['prefix' => 'v1' ,  'middleware' => 'apiToken'], function () {
        Route::get('users/index'  ,  [UserController::class, 'index'])->name('api.users.show');
        Route::get('user/show/{id}'  ,  [UserController::class, 'show'])->name('api.user.show');
        Route::get('risks/show'  ,  [RiskController::class, 'show'])->name('api.user.show');


    });


});



Route::group(['prefix' => 'v1' , 'namespace' => 'Api' , 'middleware' => 'jwt.verify'], function () {

    Route::post('users/store' ,  [UserController::class, 'store'])->name('api.users.store');
    Route::post('users/update/{id}' , [UserController::class, 'update'])->name('api.users.update');
    Route::get('users/create' ,  [UserController::class, 'create'])->name('api.users.create');
    Route::get('users/edite/{id}'  ,  [UserController::class, 'edit'])->name('api.users.edite');
    Route::delete('/users/delete/{id}'  , [UserController::class, 'destroy'])->name('api.users.delete');

});


