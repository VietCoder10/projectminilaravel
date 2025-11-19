<?php
namespace App\Domain\Auth\Exception\Resources\API\Auth;
use Illuminate\Http\Resources\Json\JsonResource;
use PhpParser\Node\Expr\FuncCall;
class ProductAcctionResource extends JsonResource{
    public function toArray($request){
        $product = $this->resource['product_info']??$this->resource;
        return [
            'products'=>[
                'name'=>$product->nameprd,
                'price'=>$product->price,
                'stock'=>$product->stock,
                'image path'=>$product->image_path,
                'supplier_id'=>$product->supplier_id,
                'category_id'=>$product->category_id, 
            ]
        ];
    }
}