<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Auth;
use GuzzleHttp\Psr7\Message;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;
use Psy\CodeCleaner\FunctionReturnInWriteContextPass;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class AuthAPI extends Controller
{
    //
    public function postregister(RegisterRequest $request){
        $user=User::create([
            'name' => $request->input('name'),
            'email'=>$request->input('email'),
            'password'=>Hash::make($request->input("password"))
        ]);
        return response()->json(['message'=>'successfully']);
    }



    
    public function postLogin(LoginRequest $request){
        $credentials = $request->only('email','password');
        if(! $token = Auth::guard('api')->attempt($credentials)){
            return response()->json(['error'=>'Unthorized'],401);
        }
        $data = [
            'sub'=> Auth::guard('api')->user()->id,
            'radom'=>rand().time(),
            'exp'=>time()+ config('jwt.refresh_ttl')

        ];
        $refreshToken = JWTAuth::getJWTprovider()->encode($data);
        return $this->responWithToken($token, $refreshToken);
    }
    public function responWithToken($token, $refreshToken){
        return response()->json([
            'access_token' => $token,
            'refreshToken'=> $refreshToken,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
        ]);
    }

        public function createRefreshToken(){
        $data = [
            'sub'=> Auth::guard('api')->user()->id,
            'radom'=>rand().time(),
            'exp'=>time()+  config('jwt.refresh_ttl')

        ];
        $refreshToken = JWTAuth::getJWTProvider()->encode($data);
        return $refreshToken;
    }

    public function refresh(){
        $refreshToken = request()->refreshToken;
        try{
            $decode = JWTAuth::getJWTProvider()->decode($refreshToken);
            $user = User::find($decode['sub']);
            if(!$user){
                return response()->json(['error'=>"User not found"], 404);
            }
            $token = Auth::guard('api')->login(user: $user);
            //$token = JWTAuth::fromUser($user);
            //Xử lí cấp lại token mới 
            $refreshToken = $this->createRefreshToken();
            return $this->responWithToken($token,$refreshToken);
        }
        catch(JWTException  $exception){
            return response()->json([
                'error' => ' Refresh Token'
            ], 500);
        }

    }
    public function logout(Request $request){
        Auth::guard('api')->logout();

        return response()->json(['message'=>'Logout is Success']);
    }
}
