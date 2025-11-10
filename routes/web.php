<?php
use App\Http\Controllers\API\CreateStudent;
use App\Http\Controllers\API\GetStudent;
use App\Http\Controllers\API\UpdateStudent;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\DeleteStudent;

Route::get('/', function () {
    return view('welcome');
});
// Route::resource('/student',StudentController::class);
// Route::get('register',[AuthController::class,'register'])->name('register');
// Route::post('register', [AuthController::class, 'postregister'])->name('postregister');
// Route::get('login',[AuthController::class,'login'])->name('login');
// Route::post('login',[AuthController::class,'postlogin'])->name('postlogin');
// Route::post('logout',[AuthController::class,'logout'])->name('logout');

// Route::resource('products', ProductController::class);