<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\ProductRequest;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\SupplierModel;

class ProductsAPI extends Controller
{
    public function index(Request $request)
    {
        //
        $category_id = $request->input('category_id');
        $keyword = $request->input('keyword');
        $categories = CategoryModel::all();
        $products = ProductModel::when($keyword, function($query, $keyword){
                $query ->where('nameprd','like',"%$keyword%");
        })->when($category_id,function($query, $category_id){
            $query->where('category_id',"$category_id");
        })->paginate(5);
        return response()->json([
            'message' => 'Successfully',
            'product'=>$products
        ]);
    }
    public function store(ProductRequest $request)
    {
        //  
        $data = [
            'nameprd'=>$request->input('nameprd'),
            'price'=>$request->input('price'),
            'stock'=>$request->input('stock'),
            'supplier_id'=>$request->input('supplier_id'),
            'category_id'=>$request->input('category_id')
        ];
        if($request->hasFile('image_path')){
            $file = $request->file('image_path');
            $generImg = 'images'.time().'.'
                        .$request->nameprd.'.'
                        .$file->extension();
            $file->move(public_path('images'),$generImg);
            $data['image_path'] = $generImg;
        }
        $create = ProductModel::create($data);
        $create->save();
        return response()->json([
            'message' => 'Successfully',
            'product'=>$create
        ]);
    }
        public function update(Request $request, string $id)
    {
        //
        $data = [
            'nameprd'=>$request->input('nameprd'),
            'price'=>$request->input('price'),
            'stock'=>$request->input('stock'),
            'supplier_id'=>$request->input('supplier_id'),
            'category_id'=>$request->input('category_id')
        ];
        if($request->hasFile('image_path')){
            $file = $request->file('image_path');
            $generImg = 'images'.time().''
                        .$request->nameprd.'.'
                        .$file->extension();
            $file->move(base_path('images'),$generImg);
            $data['image_path']=$generImg;  
        }
            $Update = ProductModel::where('product_id','=',$id)->update($data);
            return response()->json([
                'message' => 'Successfully',
                'product'=>$Update
        ]);
    }
        public function destroy(string $id)
    {
        //
        $data = ProductModel::findOrFail($id);
        $data->delete();
        return response()->json([
                'message' => 'Successfully',
                'product'=>$data
        ]);
    }
}
