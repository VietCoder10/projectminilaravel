<?php
namespace App\Domain\Auth\UseCase\Orders;

use App\Domain\Auth\Domain\Entity\ValueObjects\OrderEntity;
use App\Domain\Auth\Infratructure\OrderRepository;

class OrderUpdateUseCase{
    private OrderRepository $orderRepository;
    public function __construct(OrderRepository $orderRepository){
        $this->orderRepository =  $orderRepository;
    }   
    public function __invoke(OrderEntity $orderEntity , string $id){
        return $this->orderRepository->update($orderEntity, $id);
    }
    public function find(string $id){
        return $this->orderRepository->show($id); // dùng show() đã có trong repository
    }
}