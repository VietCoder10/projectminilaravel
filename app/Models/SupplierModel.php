<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierModel extends Model
{
     protected $table = 'suppliers';
    public function products(){
        return $this->hasMany(ProductModel::class);
    }
}
