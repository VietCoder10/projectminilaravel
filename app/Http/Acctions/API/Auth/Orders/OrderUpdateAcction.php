<?php

namespace App\Http\Acctions\API\Auth\Orders;

use App\Domain\Auth\Domain\Entity\ValueObjects\OrderEntity;
use App\Domain\Auth\Domain\Entity\ValueObjects\OrderStatus;
use App\Domain\Auth\Exception\Responders\API\Auth\OrderResponder;
use App\Domain\Auth\UseCase\Orders\OrderUpdateUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
class OrderUpdateAcction extends Controller
{
    private OrderUpdateUseCase $orderUpdateUseCase;
    private OrderResponder $orderResponder;
    public function __construct(OrderUpdateUseCase $orderUpdateUseCase, OrderResponder $orderResponder)
    {
        $this->orderUpdateUseCase = $orderUpdateUseCase;
        $this->orderResponder = $orderResponder;
    }
    public function __invoke(OrderRequest $orderRequest, string $id)
    {
        $data = $orderRequest->validated();

        // Lấy dữ liệu cũ từ repository
        $oldOrder = $this->orderUpdateUseCase->find($id); // giả sử bạn có method find()

        $DataEntity = new OrderEntity(
            $id,
            $data['order_name'] ?? $oldOrder->GetName(),                
            isset($data['order_date']) ? new \DateTimeImmutable($data['order_date']) : $oldOrder->GetDate(),
            $data['total'] ?? $oldOrder->GetTotal(),
            isset($data['status']) ? OrderStatus::fromString($data['status']) : $oldOrder->GetStatus()
        );

        $updatedOrder = $this->orderUpdateUseCase->__invoke($DataEntity, $id);

        return $this->orderResponder->__invoke($updatedOrder);
    }
}