<?php

namespace App\Http\Controllers;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuthController extends Controller
{
    // 
    public function __construct()
    {
    }

    public function register()
    {
         return Inertia::render('Auth/RegisterWithForm'); // ✔ đúng chuẩn
    }
    public function postregister(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input("password"))
        ]);
        Auth::login($user);
        return back()->with([
            'message' => 'Register successfully'
        ]);
    }
    public function login()
    {
        return Inertia::render('Auth/LoginWithForm');
    }
    public function postlogin(LoginRequest $request)
    {
        $credetails = $request->only('email', 'password');
        if (Auth::attempt($credetails)) {
            $request->session()->regenerate();
            if (Auth::user()->role === 'admin') {
                return Inertia::render('Home');
            } elseif (Auth::user()->role === 'user') {
                return abort(404);
            }
        }
        return back()->withErrors([
            'email' => 'Sai r chạy đi'
        ]);
    }
    public function logout(Request $request)
    {
        // Đăng xuất user
        Auth::guard('admin')->logout();
        // Hủy session hiện tại
        $request->session()->invalidate();
        // Tạo session mới
        $request->session()->regenerateToken();
        // Redirect về trang login
        return redirect(route('admin.login'));
    }
}
