<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItemModel extends Model
{
    //
    protected $table = 'orders_item';
    protected $primaryKey = 'orderitem_id';
    protected $fillable =[
        'order_id',
        'product_id',
        'quantity',
        'price',
    ];
    public $timestamps = false;
    public function order(){
        return $this->belongsTo(OrdersModel::class,'order_id','order_id');
    }
    public function products(){
        return $this->belongsTo(ProductModel::class, 'product_id','product_id');
    }
}
