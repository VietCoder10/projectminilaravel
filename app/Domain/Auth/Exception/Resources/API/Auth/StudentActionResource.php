<?php

namespace App\Domain\Auth\Exception\Resources\API\Auth;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentActionResource extends JsonResource{
    public function toArray($request){
        $student = $this->resource['student_info'] ?? $this->resource;
        return [
            'student'=>[
                'id'=>$student->student_id,
                'name'=>$student->namestd,
                'date'=>$student->datestd,
                'code'=>$student->codestd,
                'image_path'=>$student->image_path,
                'class_id'=>$student->class_id
            ]
            ];
    }
}