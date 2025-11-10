<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\SupplierModel;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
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
        return view('products.homeprf',[
            'products'=> $products,
            'categories'=>$categories
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        return view('products.createprd',[
            'categories' => CategoryModel::all(),
            'suppliers' => SupplierModel::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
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
        return redirect('/products');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $product = ProductModel::findOrFail($id);
        return view('products.detail')->with('product', $product);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $supplier = SupplierModel::all();
        $category = CategoryModel::all();
        $product = ProductModel::findOrFail($id);
        return view('products.updateprd',[
            'product' => $product,
            'categories'=>$category,
            'suppliers'=>$supplier,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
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
            return redirect('/products');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $data = ProductModel::findOrFail($id);
        $data->delete();
        return redirect('/products');  
    }
}
