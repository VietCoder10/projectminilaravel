<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class UserDemo extends Controller
{
    //
    public function index(){
        return Inertia::render('Users',['username'=>'Việt Đẹp Trai']);
    }
}
