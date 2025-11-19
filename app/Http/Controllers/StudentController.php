<?php

namespace App\Http\Controllers;

use App\Domain\Auth\UseCase\Students\StudentCreateUseCase;
use App\Domain\Auth\UseCase\Students\StudentDeleteUseCase;
use App\Domain\Auth\UseCase\Students\StudentGetUserCase;
use App\Domain\Auth\UseCase\Students\StudentShowUseCase;
use App\Domain\Auth\UseCase\Students\StudentUpdateUseCase;
use App\Http\Acctions\API\Auth\Students\StudentUpdateAcction;
use App\Http\Requests\StudentRequest;
use App\Models\Classes;
use App\Models\StudentModel;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Inertia\Inertia;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private StudentCreateUseCase $studentCreateUseCase;
    private StudentDeleteUseCase $studentDeleteUseCase;
    private StudentGetUserCase $studentGetUserCase;
    private StudentUpdateUseCase $studentUpdateUseCase;
    private StudentShowUseCase $studentShowUseCase;

    public function __construct(StudentCreateUseCase $studentCreateUseCase,
                                StudentDeleteUseCase $studentDeleteUseCase,
                                StudentGetUserCase $studentGetUserCase,
                                StudentUpdateUseCase $studentUpdateUseCase,
                                StudentShowUseCase $studentShowUseCase){
        $this->studentCreateUseCase = $studentCreateUseCase;
        $this->studentDeleteUseCase=$studentDeleteUseCase;
        $this->studentGetUserCase=$studentGetUserCase;
        $this->studentShowUseCase = $studentShowUseCase;
        $this->studentUpdateUseCase = $studentUpdateUseCase;

    }

    public function index(Request $request)
    {
        $students = $this->studentGetUserCase->__invoke($request);
        $keyword = $request->input('keyword', '');
        return Inertia::render('Student/StudentHome',[
             // Trích array dữ liệu cho Vue
            'students' => $students->map(fn($student) => [
                'student_id' => $student->student_id,
                'namestd' => $student->namestd,
                'codestd' => $student->codestd,
                'classes' => $student->classes,
            ])->all(),
            // Lấy array links pagination
            'links' => $students->toArray()['links'],

            'keyword' => $keyword,
        ]);
    }
    public function create()
    {
        $classes = Classes::all();
        return Inertia::render('Student/CreateStudent',[
            'classes'=> $classes
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StudentRequest $request)
    {
        $CreateStudent = $this->studentCreateUseCase->__invoke($request);

       return redirect()->route('home');
        //dd($generImg); 
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = $this->studentShowUseCase->__invoke($id);
        //dd($student);
        return Inertia::render('Student/StudentDetail',[
            'student' => $student,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $class = Classes::all();
        $student = StudentModel::with('classes')->find($id);
        return Inertia::render('Student/EditStudent',[
            'student' => $student,
            'classes' => $class,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $UpdateStudent =$this->studentUpdateUseCase->__invoke($request, $id);
        return redirect()->route('home');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = $this->studentDeleteUseCase->__invoke($id);
        return redirect()->route('home');
    }
}
