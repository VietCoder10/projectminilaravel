<?php

namespace App\Domain\Auth\Exception\Responders\API\Auth;

use App\Domain\Auth\Domain\Entity\ValueObjects\OrderEntity;
use App\Domain\Auth\Exception\Resources\API\Auth\OrderResource;

class OrderResponder{
    public function __invoke(OrderEntity $orderEntity){
        return new OrderResource($orderEntity);
    }
}