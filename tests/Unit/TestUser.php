<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Domain\Auth\Domain\Entity\UserEntity;
use App\Models\User;
use App\Domain\Auth\Exception\Responders\API\Auth\UserInfoActionResponder;
use App\Domain\Auth\Exception\Resources\API\Auth\UserInfoActionResource;

class TestUser extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        // Tạo user bằng factory
        $user = User::factory()->make();

        // Tạo entity
        $userEntity = new UserEntity($user);

        // Tạo responder
        $responder = new UserInfoActionResponder();

        // Gọi __invoke
        $resource = $responder($userEntity);

        // Kiểm tra
        $this->assertInstanceOf(UserInfoActionResource::class, $resource);
        $this->assertEquals($user, $resource->user_info);
    }
}
