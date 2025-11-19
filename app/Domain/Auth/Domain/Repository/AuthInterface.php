<?php
namespace App\Domain\Auth\Domain\Repository;

use App\Domain\Auth\Domain\Entity\AuthEntity;
use App\Domain\Auth\Domain\Entity\UserEntity;
use App\Models\User;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;


interface AuthInterface{
        // Đăng ký user, trả về entity
    // public function register(RegisterRequest $request): UserEntity;

    // Đăng nhập, trả về AuthTokenEntity
    public function login(LoginRequest $request): AuthEntity;

    // Refresh token, trả về AuthTokenEntity mới
    public function refreshToken(string $refreshToken): AuthEntity;

    // Logout, trả về bool
    // public function logout(): bool;
}