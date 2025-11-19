<?php
namespace App\Domain\Auth\Infratructure;


use App\Domain\Auth\Domain\Repository\ProductInterface;
use App\Http\Requests\ProductRequest;
use App\Models\ProductModel;
use Carbon\Carbon;
use App\Domain\Auth\Domain\Entity\ProductEntity;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProductRepository implements ProductInterface
{
    private ProductModel $productModel;
    public function __construct(ProductModel $productModel)
    {
        $this->productModel = $productModel;
    }
    public function get(Request $request): LengthAwarePaginator
    {

        $product = $this->productModel->when($request['free_word'], function ($query, $keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->orWhere('nameprd', 'like', "%$keyword%");
            });
        })->paginate(10);
        return $product;
    }
    public function show(string $id): ProductModel
    {
        $product = $this->productModel->find($id);
        return $product;
    }
    public function store(ProductRequest $productRequest): ProductModel
    {
        $ProductModel = new ProductModel();
        $data = $ProductModel->fill($productRequest->except('image_path'));
        if ($productRequest->hasFile('image_path')) {
            $file = $productRequest->file('image_path');
            $genImg = 'images' . time() . '.'
                . $productRequest->nameprd . '.'
                . $file->clientExtension();
            $file->move(public_path('images'), $genImg);
            $data['image_path'] = $genImg;
        }
        $data->save();
        return $data;
    }
    public function update(ProductRequest $productRequest, string $id): ProductModel
    {
        $UpdatePrd = $this->productModel->findOrFail($id);
        $UpdatePrd->fill($productRequest->except('image_path'));
        if ($productRequest->hasFile('image_path')) {
            $file = $productRequest->file('image_path');
            $genImg = 'images' . time() . '.'
                . $productRequest->nameprd . '.'
                . $file->clientExtension();
            $file->move(public_path('images'), $genImg);
            $UpdatePrd['image_path'] = $genImg;

        }
        $UpdatePrd->save();
        return $UpdatePrd;
    }
    public function destroy(string $id): bool
    {
        $DelePrd = $this->productModel->find($id);
        return $DelePrd->delete();
    }
}

