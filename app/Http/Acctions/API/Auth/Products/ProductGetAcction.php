<?php
namespace App\Http\Acctions\API\Auth\Products;

use App\Domain\Auth\Exception\Resources\API\Auth\ProductAcctionResource;
use App\Domain\Auth\UseCase\Products\ProductGetUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use App\Domain\Auth\Exception\Responders\API\Auth\ProductAcctionResponder; 

class ProductGetAcction extends Controller{
    private ProductGetUseCase $productGetUseCase;
    private ProductAcctionResponder $productAcctionResponder;
    public function __construct(ProductGetUseCase $productGetUseCase,ProductAcctionResponder $productAcctionResponder){
        $this->productGetUseCase = $productGetUseCase;
        $this->productAcctionResponder = $productAcctionResponder;
    }
    public function __invoke(Request $request){
        $GetProduct = $this->productGetUseCase->__invoke($request);
        return ProductAcctionResource::collection($GetProduct->getCollection());
    }
}