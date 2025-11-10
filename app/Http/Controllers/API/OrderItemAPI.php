<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrderItemModel;
class OrderItemAPI extends Controller
{
        public function store(Request $request){
        $orderId = $request->input('order_id');
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity');
        $price = $request->input('price');

        $check = OrderItemModel::where('product_id', $productId,)
                                ->where('order_id', $orderId)->first();
        if($check){
            $check->quantity+=$quantity;
            $check->save();
        }
        else{
            $create = OrderItemModel::create([
                'order_id'=>$orderId,
                'product_id'=>$productId,
                'quantity'=>$quantity,
                'price'=>$price,
            ]);
            $create->save();
        }
        return response()->json([
            'message'=>'create is successfully',
            'data'=>$create
        ]);
    }
        public function update(Request $request, $id){
            $item = OrderItemModel::findOrFail($id);
            $acction = $request->input('action');
            $quantity = (int)$request->input('quantity');
            if($acction =='decrease'&& $quantity >1 ){
                $item->quantity-=1;
            }
            else if($acction == 'increase'){
                $item->quantity+=1;
            }
            $item->save();
        return response()->json([
            'message'=>'update is successfully',
            'data'=>$item
        ]);
    }
        public function destroy($id){
        $delete = OrderItemModel::findOrFail($id);
        $orderId = $delete->order_id;
        $delete->delete();
        return response()->json([
            'message'=>'Successfully'
        ]);
    }
}
