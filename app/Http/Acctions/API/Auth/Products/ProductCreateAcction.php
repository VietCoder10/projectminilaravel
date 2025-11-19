<?php

namespace App\Http\Acctions\API\Auth\Products;
use App\Domain\Auth\Exception\Resources\API\Auth\OrderResource;
use App\Domain\Auth\Exception\Resources\API\Auth\ProductAcctionResource;
use App\Domain\Auth\UseCase\Products\ProductCreateUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use App\Domain\Auth\Exception\Responders\API\Auth\ProductAcctionResponder; 


class ProductCreateAcction extends Controller{
    private ProductAcctionResponder $productAcctionResponder;
    private ProductCreateUseCase $productCreateUseCase;
    public function __construct(ProductAcctionResponder $productAcctionResponder,ProductCreateUseCase $productCreateUseCase){
        $this->productAcctionResponder = $productAcctionResponder;
        $this->productCreateUseCase = $productCreateUseCase;
    }
    public function __invoke(ProductRequest $request){
        $CreateProduct = $this->productCreateUseCase->__invoke($request);
        return OrderResource::collection($CreateProduct);
    }
}