<?php
namespace App\Domain\Auth\UseCase\Orders;

use App\Domain\Auth\Domain\Entity\ValueObjects\OrderEntity;
use App\Domain\Auth\Infratructure\OrderRepository;
use App\Http\Requests\OrderRequest;
use PhpParser\Node\Expr\FuncCall;

final class OrderGetUseCase{
    private OrderRepository $orderRepository;
    public function __construct(OrderRepository $orderRepository){
        $this->orderRepository=$orderRepository;
    }
    public function __invoke(string $free_word=null, int $perPage = 5){
        return $this->orderRepository->index($free_word);
    }
}