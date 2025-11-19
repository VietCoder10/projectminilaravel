<?php
//Nhận dữ liệu từ UseCase thông qua Action để định nghĩa dữ liệu
//Lúc nào cũng phải có namespace
namespace App\Domain\Auth\Exception\Responders\API\Auth;
//Khai báo sử dụng các hàm UserEntity và UserInfoActionResource
use App\Domain\Auth\Domain\Entity\UserEntity;
use App\Domain\Auth\Exception\Resources\API\Auth\UserInfoActionResource;

// Khai báo final class: Đảm bảo nó chạy đúng với nhiệm vụ của nó không bị các class khác kế thừa.
final class UserInfoActionResponder{
    /**
     * Summary of __invoke
     * @param UserEntity $userEntity
     * @return UserInfoActionResource
     */
    public function __invoke(UserEntity $userEntity):UserInfoActionResource{
        $resourceAry = $this->makeAuthForResource($userEntity);
        return new UserInfoActionResource($resourceAry);
    }
    /**
     * Summary of makeAuthForResource
     * @param UserEntity $userEntity
     * @return array
     */
    public function makeAuthForResource(UserEntity $userEntity){
        return [
            'user_info' => $userEntity->getUser(),
        ];
}
}

