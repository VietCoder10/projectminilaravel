<?php

namespace App\Domain\Auth\UseCase\Orders;

use App\Domain\Auth\Domain\Entity\ValueObjects\OrderEntity;
use App\Domain\Auth\Infratructure\OrderRepository;

final class OrderCreateUseCase{
    private OrderRepository $orderRepository;
    public function __construct(OrderRepository $orderRepository){
        $this->orderRepository = $orderRepository;
    }
    public function __invoke(OrderEntity $orderEntity){
        return $this->orderRepository->store($orderEntity);
    }
}