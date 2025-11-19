<?php
use App\Http\Controllers\API\CreateStudent;
use App\Http\Controllers\API\GetStudent;
use App\Http\Controllers\API\UpdateStudent;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserDemo;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\DeleteStudent;
use Inertia\Inertia;


Route::get('/', function () {
    return Inertia::render('Home');
});

// //C1:    
// Route::get('/about',function(){
//     return inertia('Product');
// });
//C2:
Route::inertia('/about', 'About',['user'=>'Của Việt Vũ']);
//user profile route get(uri, blade, data)
Route::inertia('/user','Users',['username'=>'Mahmoud']);

Route::get('profile',[UserDemo::class,'index']);


Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'postregister']);
Route::get('/login',[AuthController::class,'login']);
Route::post('login', [AuthController::class,'postlogin']);

Route::delete('students/delete/{id}',[StudentController::class,'destroy']);
Route::get('/students/{id}/edit', [StudentController::class, 'edit']);
Route::put('/students/update/{id}',[StudentController::class,'update'])->name('students.update');
Route::post('/students/store',[StudentController::class,'store']);
Route::get('/students/create', [StudentController::class, 'create']);
Route::get('/students',[StudentController::class,'index'])->name('home');
Route::get('/students/{id}',[StudentController::class, 'show']);

Route::get('/avc', function () {
    return 'hi';
});