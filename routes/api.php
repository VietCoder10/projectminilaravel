<?php
use App\Domain\Auth\UseCase\Orders\OrderCreateUseCase;
use App\Http\Acctions\API\Auth\Auth\LoginAcction;
use App\Http\Acctions\API\Auth\Orders\OrderCreateAcction;
use App\Http\Acctions\API\Auth\Orders\OrderGetAcction;
use App\Http\Acctions\API\Auth\Orders\OrderUpdateAcction;
use App\Http\Acctions\API\Auth\Products\ProductDeleteAction;
use App\Http\Acctions\API\Auth\Products\ProductGetAcction;
use App\Http\Acctions\API\Auth\Products\ProductShowAcction;
use App\Http\Acctions\API\Auth\Products\ProductUpdateAcction;
use App\Http\Acctions\API\Auth\Students\StudentAcction;
use App\Http\Acctions\API\Auth\Products\ProductCreateAcction;
use App\Http\Acctions\API\Auth\Students\StudentDeleteAcction;
use App\Http\Acctions\API\Auth\Students\StudentGetAcction;
use App\Http\Acctions\API\Auth\Students\StudentUpdateAcction;
use App\Http\Acctions\API\Auth\UserInfoAcction;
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

    Route::post('login', LoginAcction::class)->name('postlogin');
    
    Route::post('refresh', [AuthAPI::class, 'refresh']);
    Route::group(['middleware' => 'auth:api'], function () {
        Route::post('logout', [AuthAPI::class, 'logout'])->name('logout');

        Route::get('/students', [StudentAPI::class, 'index']);

        Route::post('/products',ProductCreateAcction::class);
        Route::get('/products', ProductGetAcction::class);
        Route::get('/products/{id}',ProductShowAcction::class);
        Route::put('/products/{id}',ProductUpdateAcction::class);
        Route::delete('products/{id}', ProductDeleteAction::class);
   

        Route::get('/orders', OrderGetAcction::class);
        Route::post('/orders',OrderCreateAcction::class);
        Route::put('/orders/{id}',OrderUpdateAcction::class);
        Route::delete('/orders/{id}', [OrderAPI::class, 'destroy']);

        Route::post('/ordersitem',[OrderItemAPI::class,'store']);
        Route::put('/ordersitem/{id}',[OrderItemAPI::class,'update']);
        Route::delete('/ordersitem/{id}', [OrderItemAPI::class, 'destroy']);

        Route::get('/info_user', UserInfoAcction::class);
        Route::post('/students', StudentAcction::class);
        Route::get('/students', StudentGetAcction::class);
        Route::put('/students/{id}', StudentUpdateAcction::class);
         Route::delete('/students/{id}', StudentDeleteAcction::class);
    });

});
