<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdersModel extends Model
{
    //
    protected $table = 'orders';
    protected $primaryKey = 'order_id';
    public $timestamps = true;
    protected $fillable = [
        'order_name',
        'order_date',
        'total',
        'status',   
    ];
    public function orderitem(){
        return $this->hasMany(OrderItemModel::class,'order_id','order_id');
    }

}
