<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StudentRequest;
use App\Models\Classes;
use App\Models\StudentModel;
use Illuminate\Routing\Controllers\HasMiddleware;
class StudentAPI extends Controller
{
       public function index(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $students = StudentModel::when($keyword,function($query, $keyword){
        $query->where('namestd', 'like',"%$keyword%")
            ->orWhere('codestd','like',"%$keyword%");
        })->paginate(2);
        //dd($student);
        return response()->json([
            'data'=>$students
        ]);
    }
        public function store(StudentRequest $request)
    {
        $data = [
            'namestd' => $request->input('namestd'),
            'datestd' =>  $request->input('datestd'),
            'codestd' =>  $request->input('codestd'),
            'class_id' =>  $request->input('class_id'),
        ];
        if($request->hasFile('image_path')){
                $file = $request->file('image_path');
                $generImg = 'image'.time().'.'
                .$request->namestd.'.'
                .$file->extension();   
                $file->move(public_path('images'), $generImg);
                $data['image_path'] = $generImg;
        }
    
       $student = StudentModel::create($data);   
       $student->save();
       return response()->json([
            'data'=>$student
        ]);
    }
        public function show(string $id)
    {
        $classes = Classes::all();
        $student = StudentModel::find($id);
        //dd($student);
        return view('students.detail',compact('student','classes'));
    }
        public function update(Request $request, string $id)
    {
        $data = [
                    'namestd' => $request->get('namestd'),
                    'datestd' =>  $request->get('datestd'),
                    'codestd' =>  $request->get('codestd'),
                    'class_id' =>  $request->get('class_id'),
        ];
        if($request->hasFile('image_path')){
            $file = $request->file('image_path');
            $generImg = 'image'.time().'.'.$request->namestd.'.'.$file->extension();
            $file->move(public_path('images'), $generImg);
            $data['image_path'] = $generImg;
        }
        
        $student = StudentModel::where('student_id',$id) 
                ->update($data);
        return response()->json([
            'message'=>'Update successfully',
            'data'=>$student
        ]);
    }
        public function destroy(string $id)
    {
        $student = StudentModel::find($id);
        $student->delete();
     return response()->json([
            'message'=>'Destroy is successfully',
            'data'=>$student
        ]);
    }
}
