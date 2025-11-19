<?php

namespace App\Domain\Auth\Infratructure;


use App\Domain\Auth\Domain\Repository\StudentInterface;
use App\Http\Requests\StudentRequest;
use App\Models\StudentModel;
use App\Models\User;
use Carbon\Carbon;
use App\Domain\Auth\Domain\Entity\StudentEntity;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class StudentRepository implements StudentInterface{
    private StudentModel $student;

    public function __construct(StudentModel $student){
        $this->student = $student;
    }
    public function get($request): LengthAwarePaginator{
        $student = $this->student->when($request['key_word'],function ($query,$keyword){
            $query->where(function($q) use ($keyword){
                $q->orWhere('namestd','like',"%$keyword%");
            });
        })->paginate(perPage: 5);
        return $student;
    }
    public function show(string $id): ?StudentModel{
        $student = $this->student->with('classes')->findOrFail($id);
        return $student;
    }
    public function store(StudentRequest $request): StudentModel{
        $student = new StudentModel();
        $student->fill($request->except('image_path'));
        if($request->hasFile('image_path')){
            $file = $request->file('image_path');
            $genImg = 'images'.time().'.'
                    .$request->namestd.'.'
                    .$file->clientExtension();
            $file->move(public_path('images'),$genImg);
            $student->image_path = $genImg;
        }
        $student->save();
        return   $student;

    }
    public function update(Request $request, string $id): ?StudentModel{
        $student = $this->show($id);
        if(!$student){  
            return null;
        }
        $student->fill($request->except('image_path'));
        if($request->hasFile('image_path')){
            $file = $request->file('image_path');
            $genImg = 'images/'.time().'.'
                    .$request->namestd.'.'
                    .$file->clientExtension();
            $file->move(public_path('images'),$genImg);
            $student->image_path = $genImg;
        }
        $student->save();
        return $student;
    }
    public function destroy(string $id): bool{
        return $this->show($id)->delete();
    }
}