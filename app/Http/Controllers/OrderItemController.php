<?php

namespace App\Http\Controllers;

use App\Models\OrderItemModel;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    //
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
        return redirect()->route('admin.orders.show', ['order' => $orderId]);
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
            return redirect()->back();
    }
    public function destroy($id){
        $delete = OrderItemModel::findOrFail($id);
        $orderId = $delete->order_id;
        $delete->delete();
        return redirect()->route('admin.orders.show',$orderId);
    }
}
