<?php

namespace App\Domain\Auth\Domain\Entity;

use App\Models\ProductModel;

class ProductEntity{
    private ProductModel $ProductModel;

    public function __construct(ProductModel $productModel){
        $this->setProduct($productModel);
    }
    public function getProduct(){
        return $this->ProductModel;
    }
    public function setProduct(ProductModel $ProductModel){
        $this->ProductModel = $ProductModel;
    }
}