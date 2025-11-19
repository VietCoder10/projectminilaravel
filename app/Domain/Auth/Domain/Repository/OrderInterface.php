<?php   

namespace App\Domain\Auth\Domain\Repository;

use App\Domain\Auth\Domain\Entity\ValueObjects\OrderEntity;
use Illuminate\Pagination\LengthAwarePaginator;    

interface OrderInterface{
    public function index(string $keyword = null, int $perPage = 5):LengthAwarePaginator;
    public function store(OrderEntity $orderEntity): OrderEntity;
    public function show(string $id): OrderEntity;
    public function update(OrderEntity $orderEntity, string $id): OrderEntity;


}