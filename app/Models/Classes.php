<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    use HasFactory; // 🔹 Bắt buộc để dùng ::factory()

    protected $table = 'classes';
    protected $primaryKey = 'class_id';
    protected $fillable = ['classname'];
    public $timestamps = true;

    public function students()
    {
        return $this->hasMany(StudentModel::class, 'class_id', 'class_id');
    }
}
