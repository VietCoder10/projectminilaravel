<?php
namespace App\Domain\Auth\Infratructure;

use App\Domain\Auth\Domain\Entity\ProductEntity;
use App\Domain\Auth\Domain\Entity\ValueObjects\OrderEntity;
use App\Domain\Auth\Domain\Entity\ValueObjects\OrderStatus;
use App\Domain\Auth\Domain\Repository\OrderInterface;
use App\Domain\Order\Domain\Entity\OrderItemEntity;
use App\Models\OrderItemModel;
use App\Models\OrdersModel;
use App\Models\ProductModel;
use DateTimeImmutable;
use Illuminate\Pagination\LengthAwarePaginator;
class OrderRepository implements OrderInterface
{
    public function store(OrderEntity $orderEntity): OrderEntity
    {
        $order = new OrdersModel();
        $order->fill([
            'order_name' => $orderEntity->GetName(),
            'order_date' => $orderEntity->GetDate()->format('Y-m-d H:i:s'),
            'total' => $orderEntity->GetTotal(),
            'status' => $orderEntity->GetStatus()->value(),
        ]);
        $order->save();
        return new OrderEntity(
            $order->order_id,
            $orderEntity->GetName(),
            $orderEntity->GetDate(),
            $orderEntity->GetTotal(),
            $orderEntity->GetStatus(),

        );
    }
    public function index(string $free_word = null, int $perPage = 5): LengthAwarePaginator
    {
        $search = OrdersModel::when($free_word, function ($query, $keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->orWhere('order_name', 'like', "%$keyword%");
            });
        })->paginate($perPage);
        $search->getCollection()->transform(fn($m) => new OrderEntity(
            $m->order_id,
            $m->order_name,
            new DateTimeImmutable($m->order_date),
            $m->total,
            OrderStatus::fromString($m->status)
        ));
        return $search;

    }
    public function show(string $id): OrderEntity
    {
        $orderModel = OrdersModel::findOrFail($id);
        $orderItems = OrderItemModel::where('order_id', $id)->get();
        $products = ProductModel::all();

        // Map OrderItemModel sang OrderItemEntity[]
        $orderItemEntities = $orderItems->map(fn($n) => new OrderItemEntity(
            $n->orderitem_id,
            $n->order_id,
            $n->product_id,
            $n->quantity,
            (float) $n->price
        ))->toArray();

        // Map ProductModel sang ProductEntity[]
        $productEntities = $products->map(fn($n) => new ProductEntity($n))->toArray();

        // Trả về OrderEntity và nhúng items + products
        return new OrderEntity(
            $orderModel->order_id,
            $orderModel->order_name,
            new \DateTimeImmutable($orderModel->order_date),
            (float) $orderModel->total,
            OrderStatus::fromString($orderModel->status),
            $orderItemEntities,  // truyền items vào
            $productEntities     // truyền products vào
        );
    }

    public function update(OrderEntity $orderEntity, string $id): OrderEntity
    {
        $Order = OrdersModel::find($id);

        $Order->order_name = $orderEntity->GetName();
        $Order->order_date = $orderEntity->GetDate()->format('Y-m-d H:i:s');
        $Order->total = $orderEntity->GetTotal();
        $Order->status = $orderEntity->GetStatus()->value(); // ✅ lưu enum thành string

        $Order->save();
        return $orderEntity;
    }
}