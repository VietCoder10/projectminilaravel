<?php


namespace App\Http\Acctions\API\Auth\Products;

use App\Domain\Auth\Exception\Resources\API\Auth\ProductAcctionResource;
use App\Domain\Auth\UseCase\Products\ProductShowUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use App\Domain\Auth\Exception\Responders\API\Auth\ProductAcctionResponder; 

class ProductShowAcction extends Controller{
    private ProductShowUseCase $productShowUseCase;
    private ProductAcctionResponder $productAcctionResponder;
    public function __construct(ProductShowUseCase $productShowUseCase,ProductAcctionResponder $productAcctionResponder ){
            $this->productShowUseCase  = $productShowUseCase;
            $this->productAcctionResponder= $productAcctionResponder;
    }
    public function __invoke(string $id){
        $ShowProduct = $this->productShowUseCase->__invoke($id);
        return $this->productAcctionResponder->__invoke($ShowProduct);
    }
}