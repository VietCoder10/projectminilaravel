<?php

namespace App\Domain\Auth\Infratructure;
use App\Domain\Auth\Domain\Entity\AuthEntity;
use App\Domain\Auth\Domain\Repository\AuthInterface;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Carbon\Carbon;
use App\Domain\Auth\Domain\Entity\UserEntity;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;


class AuthRepository implements AuthInterface
{
    // Đăng ký user, trả về entity
    // public function register(RegisterRequest $request): UserEntity{

    // }

    // Đăng nhập, trả về AuthTokenEntity
    public function login(LoginRequest $request): AuthEntity
    {
        $credential = $request->only('email', 'password');
        if (!$token = Auth::guard('api')->attempt($credential)) {
            throw new \Exception('Unauthorized');
        }
        $refreshToken = $this->CreateRefreshToken(Auth::guard('api')->user()->id);
        return new AuthEntity($token, $refreshToken, JWTAuth::factory()->getTTL() * 60);
    }
    public function CreateRefreshToken(int $userId)
    {
        $payload = [
            'sub' => $userId,
            'rand' => rand() . time(),
            'exp' => time() + config('jwt.refresh_ttl')
        ];
        return JWTAuth::getJWTProvider()->encode($payload);
    }

    // Refresh token, trả về AuthTokenEntity mới
    public function refreshToken(string $refreshToken): AuthEntity
    {
        try {
           $payload = JWTAuth::getJWTProvider()->decode($refreshToken);
           $user = User::find($payload['sub']);
            if(!$user) throw new \Exception("User not found");

            $accesToken = Auth::guard('api')->login($user);
            $refreshToken = $this->CreateRefreshToken($user->id);

            return new AuthEntity(
                $accesToken,
                $refreshToken,
                JWTAuth::factory()->getTTL()*60,
            );

        } catch (JWTException $e) {
            throw new \Exception("Invalid refresh token");
        }
    }
}