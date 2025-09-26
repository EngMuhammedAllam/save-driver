<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\RiskController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RiskImageController;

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

Route::get('/', function () {
    return view('login');
});

Route::get('/test', function () {
    return view('admin.cars.create');
});



Route::group(['middleware' => 'auth' , 'prefix' => 'admin'], function () {

    Route::get('/dashboard' , [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('users/index'  ,  [UserController::class, 'index'])->name('admin.users.index');
    Route::get('users/create' ,  [UserController::class, 'create'])->name('admin.users.create');
    Route::post('users/store' ,  [UserController::class, 'store'])->name('admin.users.store');
    Route::get('users/edite/{id}'  ,  [UserController::class, 'edit'])->name('admin.users.edite');
    Route::post('users/update/{id}' , [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{id}/delete'  , [UserController::class, 'destroy'])->name('admin.users.delete');

    Route::get('cars/index'  ,   [CarController::class, 'index'])->name('admin.cars.index');
    Route::get('cars/create' ,   [CarController::class, 'create'])->name('admin.cars.create');
    Route::post('cars/store' ,   [CarController::class, 'store'])->name('admin.cars.store');
    Route::get('cars/edite/{id}'  ,  [CarController::class, 'edit'])->name('admin.cars.edite');
    Route::post('cars/update/{id}' , [CarController::class, 'update'])->name('admin.cars.update');
    Route::delete('cars/{id}/delete'  , [CarController::class, 'destroy'])->name('admin.cars.delete');


    Route::get('drivers/index'  ,   [DriverController::class, 'index'])->name('admin.drivers.index');
    Route::get('drivers/create' ,   [DriverController::class, 'create'])->name('admin.drivers.create');
    Route::post('drivers/store' ,   [DriverController::class, 'store'])->name('admin.drivers.store');
    Route::get('drivers/edite/{id}'  ,  [DriverController::class, 'edit'])->name('admin.drivers.edite');
    Route::post('drivers/update/{id}' , [DriverController::class, 'update'])->name('admin.drivers.update');
    Route::delete('drivers/delete/{id}'  , [DriverController::class, 'destroy'])->name('admin.drivers.delete');

    Route::get('trips/index'  ,   [TripController::class, 'index'])->name('admin.trips.index');
    Route::get('trips/create' ,   [TripController::class, 'create'])->name('admin.trips.create');
    Route::post('trips/store' ,   [TripController::class, 'store'])->name('admin.trips.store');
    Route::get('trips/edite/{id}'  ,  [TripController::class, 'edit'])->name('admin.trips.edite');
    Route::post('trips/update/{id}' , [TripController::class, 'update'])->name('admin.trips.update');
    Route::delete('trips/{id}/delete'  , [TripController::class, 'destroy'])->name('admin.trips.delete');


    Route::get('risks/index'  ,   [RiskController::class, 'index'])->name('admin.risks.index');
    Route::get('risks/create' ,   [RiskController::class, 'create'])->name('admin.risks.create');
    Route::post('risks/store' ,   [RiskController::class, 'store'])->name('admin.risks.store');
    Route::get('risks/edite/{id}'  ,  [RiskController::class, 'edit'])->name('admin.risks.edite');
    Route::post('risks/update/{id}' , [RiskController::class, 'update'])->name('admin.risks.update');
    Route::delete('risks/{id}/delete'  , [RiskController::class, 'destroy'])->name('admin.risks.delete');
    Route::get('risks/images/show/{id}'  ,   [RiskImageController::class, 'index'])->name('admin.risk.images');
    Route::delete('risks/images/{id}/delete'  ,   [RiskImageController::class, 'destroy'])->name('admin.risks.images.delete');


    //admin.risks.images.delete


});


Route::get('/admin/test' , [App\Http\Controllers\CarController::class, 'index'])->name('admin.index');

// Route::get('/admin/cars' , [App\Http\Controllers\CarController::class, 'index'])->name('admin.cars.index');


Auth::routes([
    'register' => false,
]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/loginAllam' , function(){
    return view('login');
})->name('test');
