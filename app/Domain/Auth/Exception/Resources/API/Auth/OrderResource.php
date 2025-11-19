<?php
namespace App\Domain\Auth\Exception\Resources\API\Auth;

use App\Domain\Auth\Domain\Entity\ProductEntity;
use App\Domain\Order\Domain\Entity\OrderItemEntity;
use Illuminate\Http\Resources\Json\JsonResource;
use PhpParser\Node\Expr\FuncCall;

class OrderResource extends JsonResource{
    public function toArray($request){
        $order = $this->resource;
        return [
            'order_id'    => $order->GetId(),
            'order_name'  => $order->GetName(),
            'order_date'  => $order->GetDate()->format('Y-m-d H:i:s'),
            'total'       => $order->GetTotal(),
            'status'      => (string) $order->GetStatus(),
            // Nếu OrderEntity có mảng OrderItemEntity
            'items' => isset($order->items) ? array_map(fn(OrderItemEntity $item) => [
                'id'         => $item->getId(),
                'order_id'   => $item->getOrderId(),
                'product_id' => $item->getProductId(),
                'quantity'   => $item->getQuantity(),
                'price'      => $item->getPrice(),
                'total'      => $item->getTotal(),
            ], $order->items) : [],
            // Nếu bạn muốn trả luôn ProductEntity
            'products' => isset($order->products) ? array_map(fn(ProductEntity $p) => [
                'id'    => $p->getProduct()->id,
                'name'  => $p->getProduct()->nameprd,
                'price' => $p->getProduct()->price,
            ], $order->products) : [],
        ];
    }
}