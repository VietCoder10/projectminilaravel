<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\OrdersModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $keyword = $request->input('keyword');
        $orders = OrdersModel::when($keyword, function($query,$keyword){
            $query->where('order_name','LIKE',"%$keyword%");
        })->paginate(5);
        
        return view('orders.homeorder')->with('orders', $orders);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('orders.createorder');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OrderRequest $request)
    {
        //
        $data = [
            'order_name' => $request->input('order_name'),
            'order_date' =>$request->input('order_date'),
        ];
        $create = OrdersModel::create($data);
        $create->save();
        return redirect(route('admin.orders.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = ProductModel::all();
        $orderitem = OrderItemModel::where('order_id',$id)->get();
        $order = OrdersModel::find($id);
        return view('orders.detailorder',[
            'orderitem' => $orderitem,
            'order' => $order,
            'products' => $product,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $data = [
            'total'=>$request->input('total')
        ];
        $update = OrdersModel::where('order_id',$id);
        $update->update($data);
        return redirect()->route('admin.orders.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $delete = OrdersModel::findOrFail($id);
        $delete->delete();
        return redirect()->route('admin.orders.index');
    }
}
