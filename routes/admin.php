<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\API\CreateStudent;
use App\Http\Controllers\API\GetStudent;
use App\Http\Controllers\API\UpdateStudent;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\API\DeleteStudent;

Route::post('admin/login', [AuthController::class,'login'])->name('login');
Route::group([ 'middleware' =>'web', // bắt buộc có để session hoạt động
    'as'=>'admin.'], function(){
        Route::get('register',[AuthController::class,'register'])->name('register');
        Route::post('register', [AuthController::class, 'postregister'])->name('postregister');
        Route::get('login',[AuthController::class,'login'])->name('login');
        Route::post('login',[AuthController::class,'postlogin'])->name('postlogin');
        //Route::post('logout',[AuthController::class,'logout'])->name('logout');
        Route::group(['middleware'=>['auth','admin']], function(){  
            Route::get('logout',[AuthController::class,'logout'])->name('logout');
            Route::get('dashboard',[AdminController::class, 'index'])->name('dashboard');
            Route::resource('orders',OrderController::class);
            Route::post('orderitems',[OrderItemController::class,'store'])->name('orderitems.store');
            Route::put('orderitem/{id}',[OrderItemController::class,'update'])->name('orderitems.update');
            Route::resource('student',StudentController::class);
            Route::resource('products', ProductController::class);
            Route::delete('orderitem/{id}',[OrderItemController::class,'destroy'])->name('orderitems.destroy');
        });

        
    }
);
