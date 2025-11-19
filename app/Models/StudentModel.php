<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentModel extends Model
{
    //
    use HasFactory; 
    protected $table = 'students';
    protected $primaryKey = 'student_id';
    public $timestamps = true;
    protected $fillable = ['namestd','datestd','codestd','class_id','image_path'];
    public function classes(){
        return $this->belongsTo(Classes::class, 'class_id', 'class_id');
    }
        public function class(){
        return $this->belongsTo(Classes::class, 'class_id', 'class_id');
    }
}
