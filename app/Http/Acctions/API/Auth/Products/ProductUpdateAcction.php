<?php

namespace App\Http\Acctions\API\Auth\Products;


use App\Domain\Auth\Exception\Resources\API\Auth\ProductAcctionResource;
use App\Domain\Auth\UseCase\Products\ProductUpdateUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use App\Domain\Auth\Exception\Responders\API\Auth\ProductAcctionResponder; 

class ProductUpdateAcction extends Controller{
    private ProductUpdateUseCase $productUpdateUseCase;
    private ProductAcctionResponder $productAcctionResponder;

    public function __construct(ProductUpdateUseCase $productUpdateUseCase,ProductAcctionResponder $productAcctionResponder){
        $this->productUpdateUseCase = $productUpdateUseCase;
        $this->productAcctionResponder = $productAcctionResponder;
    }

    public function __invoke(ProductRequest $request, string $id){
        $UpdateProduct = $this->productUpdateUseCase->__invoke($request, $id);
        return $this->productAcctionResponder->__invoke($UpdateProduct);
    }
}