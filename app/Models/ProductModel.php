<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    //
    protected $table = 'products';
    protected $primaryKey = 'product_id';
    public $timestamps = true;
    protected $fillable = ['nameprd',
                            'price',
                            'stock',
                            'image_path',
                            'supplier_id',
                            'category_id'];
    public function Category(){
        return $this->belongsTo(CategoryModel::class,'category_id', 'category_id');
    }
    public function Suppliers(){
        return $this->belongsTo(SupplierModel::class,'supplier_id','supplier_id');
    }
}
