<?php

namespace App\Domain\Auth\Domain\Entity\ValueObjects;

use App\Domain\Auth\Domain\Entity\ProductEntity;
use App\Domain\Order\Domain\Entity\OrderItemEntity;
use DateTimeImmutable;
use PhpParser\Node\Expr\FuncCall;
use Ramsey\Uuid\Type\Decimal;

class OrderEntity{
    private int $order_id;
    private string $order_name;
    private DateTimeImmutable $order_date;
    private float  $total;
    private OrderStatus $status;
    /** @var OrderItemEntity[] */
    private array $items = [];

    /** @var ProductEntity[] */
    private array $products = [];

    public function __construct(
        int $order_id,
        string $order_name,
        DateTimeImmutable $order_date,
        float  $total = 0,
        ?OrderStatus $status = null,
        array $items = [],
        array $products = []
    ){
        $this->order_id = $order_id;
        $this->order_name = $order_name;
        $this->order_date = $order_date;
        $this->total = $total;
        $this->status = $status ?? OrderStatus::OPEN;
        $this->items = $items;
        $this->products = $products;
    }
    public function GetId(){
        return $this->order_id;
    }
    public function GetName(){
        return $this->order_name;
    }
    public function GetDate(){
        return $this->order_date;
    }
    public function GetTotal(){
        return $this->total;
    }
    public function GetStatus(){
        return $this->status;
    }
        // Getter cho items & products
    public function getItems(): array { return $this->items; }
    public function getProducts(): array { return $this->products; }

    public function pay(){
        if(!$this->status->isOpen()){
            throw new \DomainException("Chỉ đơn hàng có trạng thái OPEN mới đc thanh toán");
        }
        return $this->status = OrderStatus::paid();
    }

    public function cancel(){
        if($this->status->isPaid()){
            throw new \DomainException("Không thể hủy đơn hàng đã thanh toán");
        }
        return $this->status = OrderStatus::cancelled();
    }
    public function updateTotal(float  $amount){
        if($amount<0){
            throw new \DomainException("Tổng tiền không hợp lệ");
        }
        $this->total = $amount;
    }
}