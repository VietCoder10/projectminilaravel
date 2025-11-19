<?php

namespace App\Domain\Auth\UseCase;

/**
 * Điều phối dữ liệu dữ liệu từ Reposite
 * Điều phối dữ liệu từ UserEntity
 * Sử dụng JWT
 * Sử dụng AuthenticationException
 */
use App\Domain\Auth\Infratructure\UserRepository;
use App\Domain\Auth\Domain\Entity\UserEntity;
use Tymon\JWTAuth\Facades\JWTAuth;

final class UserInforUseCase
{
    private UserRepository $userRepository;
    public function __construct(UserRepository $userRepository){
        $this->userRepository = $userRepository;
    }
    public function __invoke(): UserEntity{
        return new UserEntity(user: JWTAuth::user());
    }
}