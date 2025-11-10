<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Classes;
use App\Models\StudentModel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $keyword = $request->input('keyword', '');
        $students = StudentModel::when($keyword,function($query, $keyword){
        $query->where('namestd', 'like',"%$keyword%")
            ->orWhere('codestd','like',"%$keyword%");
        })->paginate(2);
        //dd($student);
        return view('students.showstd')->with('students',$students);
    }
    // public function search(StudentRequest $request){
    //     $keyword = $request->keyword;
    //     $student = StudentModel::when($keyword, function($query,$keyword){
    //         $query->where(function($q) use ($keyword){
    //             $q->where('namestd','like',"%$keyword%")
    //             ->orWhere('codestd', 'like',"%$keyword%");
    //         });

    //     });
    //     return view('students.showstd')->with('student',$student);
    // }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = Classes::all();
        return view('students.createstd')->with('class', $classes);
    }

    /**
     * Store a newly created resource in storage.
     */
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
       return redirect()->route('admin.student.index');
        //dd($generImg); 
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $classes = Classes::all();
        $student = StudentModel::find($id);
        //dd($student);
        return view('students.detail',compact('student','classes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $class = Classes::all();
        $student = StudentModel::find($id);
        return view('students.updatestd',compact('student','class'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = [
                    'namestd' => $request->input('namestd'),
                    'datestd' =>  $request->input('datestd'),
                    'codestd' =>  $request->input('codestd'),
                    'class_id' =>  $request->input('class_id'),
        ];
        if($request->hasFile('image_path')){
            $file = $request->file('image_path');
            $generImg = 'image'.time().'.'.$request->namestd.'.'.$file->extension();
            $file->move(public_path('images'), $generImg);
            $data['image_path'] = $generImg;
        }
        
        $student = StudentModel::where('student_id',$id) 
                ->update($data);
        return redirect()->route('admin.student.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = StudentModel::find($id);
        $student->delete();
     return redirect()->route('admin.student.index');
    }
}
