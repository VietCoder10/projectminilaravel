<?php
use App\Http\Controllers\API\CreateStudent;
use App\Http\Controllers\API\GetStudent;
use App\Http\Controllers\API\OrderAPI;
use App\Http\Controllers\API\OrderItemAPI;
use App\Http\Controllers\API\ProductsAPI;
use App\Http\Controllers\API\StudentAPI;
use App\Http\Controllers\API\UpdateStudent;
use App\Http\Controllers\API\DeleteStudent;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthAPI;


Route::group([
    //'middleware'=>'api',
    'prefix' => 'auth',
], function ($router) {
    Route::post('register', [AuthAPI::class, 'postregister'])->name('postregister');
    Route::post('login', [AuthAPI::class, 'postlogin'])->name('postlogin');
    Route::post('refresh', [AuthAPI::class, 'refresh']);
    Route::group(['middleware' => 'auth:api'], function () {
        Route::post('logout', [AuthAPI::class, 'logout'])->name('logout');
        Route::get('/students', [StudentAPI::class, 'index']);
        Route::post('/students',[StudentAPI::class,'store']);
        Route::put('/students/{id}',[StudentAPI::class,'update']);
        Route::delete('/students/{id}', [StudentAPI::class, 'destroy']);

        Route::get('/products', [ProductsAPI::class, 'index']);
        Route::post('/products',[ProductsAPI::class,'store']);
        Route::put('/products/{id}',[ProductsAPI::class,'update']);
        Route::delete('/products/{id}', [ProductsAPI::class, 'destroy']);

        Route::get('/orders', [OrderAPI::class, 'index']);
        Route::post('/orders',[OrderAPI::class,'store']);
        Route::put('/orders/{id}',[OrderAPI::class,'update']);
        Route::delete('/orders/{id}', [OrderAPI::class, 'destroy']);

        Route::post('/ordersitem',[OrderItemAPI::class,'store']);
        Route::put('/ordersitem/{id}',[OrderItemAPI::class,'update']);
        Route::delete('/ordersitem/{id}', [OrderItemAPI::class, 'destroy']);
    });

});
