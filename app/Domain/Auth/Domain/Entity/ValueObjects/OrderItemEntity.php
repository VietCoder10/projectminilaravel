<?php

namespace App\Domain\Order\Domain\Entity;

class OrderItemEntity
{
    private int $id;
    private int $orderId;
    private int $productId;
    private int $quantity;
    private float $price;

    public function __construct(
        int $id,
        int $orderId,
        int $productId,
        int $quantity,
        float $price
    ) {
        $this->id = $id;
        $this->orderId = $orderId;
        $this->productId = $productId;
        $this->quantity = $quantity;
        $this->price = $price;
    }

    // ---------------------------
    // Getter Methods (Không set)
    // ---------------------------

    public function getId(): int
    {
        return $this->id;
    }

    public function getOrderId(): int
    {
        return $this->orderId;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    // Tổng tiền item
    public function getTotal(): float
    {
        return $this->quantity * $this->price;
    }
}
