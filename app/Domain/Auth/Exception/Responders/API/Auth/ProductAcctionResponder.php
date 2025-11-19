<?php

namespace App\Domain\Auth\Exception\Responders\API\Auth;

use App\Domain\Auth\Domain\Entity\ProductEntity;
use App\Domain\Auth\Exception\Resources\API\Auth\ProductAcctionResource;

final class ProductAcctionResponder{
    public function __invoke(ProductEntity $productEntity){
        $Product = $this->makeProductResource($productEntity);
        return new ProductAcctionResource($Product);
    }
    public function makeProductResource(ProductEntity $productEntity){
        return [
            'product_info'=>$productEntity->getProduct(),
        ];
    }
}