<?php

namespace App\Http\Acctions\API\Auth\Products;

use App\Domain\Auth\Exception\Resources\API\Auth\ProductAcctionResource;
use App\Domain\Auth\UseCase\Products\ProductDeleteUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use App\Domain\Auth\Exception\Responders\API\Auth\ProductAcctionResponder;

class ProductDeleteAction extends Controller{
    private ProductDeleteUseCase $productDeleteUseCase;
    private ProductAcctionResponder $productAcctionResponder;

    public function __construct(ProductDeleteUseCase $productDeleteUseCase,ProductAcctionResponder $productAcctionResponder){
        $this->productDeleteUseCase = $productDeleteUseCase;
        $this->productAcctionResponder = $productAcctionResponder;
    }
    public function __invoke(string $id){
        $DeleStudent = $this->productDeleteUseCase->__invoke($id);
        return $DeleStudent;
    }
}