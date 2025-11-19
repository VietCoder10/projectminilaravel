<?php
namespace App\Domain\Auth\UseCase\Products;


use App\Domain\Auth\Domain\Entity\ProductEntity;
use App\Domain\Auth\Exception\Resources\API\Auth\ProductAcctionResource;
use App\Domain\Auth\Infratructure\ProductRepository;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\FuncCall;

final class ProductUpdateUseCase{
    private ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository){
        $this->productRepository = $productRepository;
    }
    public function __invoke(ProductRequest $productRequest, string $id){
        $UpdateProduct = $this->productRepository->update($productRequest, $id);
        return new ProductEntity($UpdateProduct);
        
    }
}