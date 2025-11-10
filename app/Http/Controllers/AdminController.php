<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;

class AdminController extends Controller
{

    public function index(){
        return view('admin.admin');
    }
}
