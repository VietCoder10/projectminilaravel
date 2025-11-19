<?php

namespace App\Http\Acctions\API\Auth\Students;

use App\Domain\Auth\Exception\Resources\API\Auth\StudentActionResource;
use App\Domain\Auth\UseCase\Students\StudentDeleteUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use Illuminate\Http\Request;
use App\Domain\Auth\Exception\Responders\API\Auth\Students\StudentAcctionResponder;

class StudentDeleteAcction extends Controller{
    private StudentDeleteUseCase $studentDeleteUseCase;
    private StudentAcctionResponder $studentAcctionResponder;

    public function __construct(StudentDeleteUseCase $studentDeleteUseCase,
                                StudentAcctionResponder $studentAcctionResponder){
            $this->studentDeleteUseCase = $studentDeleteUseCase;
            $this->studentAcctionResponder = $studentAcctionResponder;            
    }
    public function __invoke(string $id){
        $DeleteStudent = $this->studentDeleteUseCase->__invoke($id);
        if($DeleteStudent){
        return response()->json(['message'=>'Delete is Successfully']);
        } else {
        return response()->json(['message'=>'Delete is not Successfully']);
        }
    }   
}