<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{
    //
    protected $table = 'categories';
    public function products(){
        return $this->hasMany(ProductModel::class,'category_id','category_id');
    }
}
