<?php
namespace App\Http\Acctions\API\Auth\Orders;

use App\Domain\Auth\Domain\Entity\ValueObjects\OrderEntity;
use App\Domain\Auth\Domain\Entity\ValueObjects\OrderStatus;
use App\Domain\Auth\Exception\Responders\API\Auth\OrderResponder;
use App\Domain\Auth\UseCase\Orders\OrderCreateUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;

class OrderCreateAcction extends Controller
{
    private OrderCreateUseCase $orderCreateUseCase;
    private OrderResponder $orderResponder;
    public function __construct(
        OrderCreateUseCase $orderCreateUseCase,
        OrderResponder $orderResponder
    ) {
        $this->orderCreateUseCase = $orderCreateUseCase;
        $this->orderResponder = $orderResponder;
    }
    public function __invoke(OrderRequest $orderRequest)
    {
        $status = OrderStatus::fromString($data['status'] ?? 'open');

        $data = $orderRequest->validated();
        $orderEntity = new OrderEntity(
            0,
            $data['order_name'],
            new \DateTimeImmutable($data['order_date']),
            $data['total'] ?? 0,
            $status,


        );
        $CreateOrder = $this->orderCreateUseCase->__invoke($orderEntity);
        return $this->orderResponder->__invoke($CreateOrder);
    }
}