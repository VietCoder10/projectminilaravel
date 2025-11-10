<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\OrderRequest;
use App\Models\OrdersModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;

class OrderAPI extends Controller
{
        public function index(Request $request)
    {
        //
        $keyword = $request->input('keyword');
        $orders = OrdersModel::when($keyword, function($query,$keyword){
            $query->where('order_name','LIKE',"%$keyword%");
        })->paginate(5);
        
        return response()->json([
            'mesage'=>'Successfully',
            'data'=>$orders
        ]);
    }
        public function store(OrderRequest $request)
    {
        //
        $data = [
            'order_name' => $request->input('order_name'),
            'order_date' =>$request->input('order_date'),
        ];
        $create = OrdersModel::create($data);
        $create->save();
        return response()->json([
            'mesage'=>'Successfully',
            'data'=>$create
        ]);
    }
        public function show(string $id)
    {
        $product = ProductModel::all();
        $orderitem = OrderItemModel::where('order_id',$id)->get();
        $order = OrdersModel::find($id);
        return response()->json([
            'mesage'=>'Successfully',
            'data'=>$orderitem
        ]);
    }
    public function update(Request $request, string $id)
    {
        //
        $data = [
            'total'=>$request->input('total')
        ];
        $update = OrdersModel::where('order_id',$id);
        $update->update($data);
        return response()->json([
            'mesage'=>'Successfully',
            'data'=>$update
        ]);
    }
    public function destroy(string $id)
    {
        //
        $delete = OrdersModel::findOrFail($id);
        $delete->delete();
        return response()->json([
            'mesage'=>'Successfully',
        ]);
    }
}
