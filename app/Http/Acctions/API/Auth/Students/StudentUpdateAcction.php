<?php
namespace App\Http\Acctions\API\Auth\Students;

use App\Domain\Auth\Exception\Resources\API\Auth\StudentActionResource;
use App\Domain\Auth\UseCase\Students\StudentGetUserCase;
use App\Domain\Auth\UseCase\Students\StudentUpdateUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use Illuminate\Http\Request;
use App\Domain\Auth\UseCase\Students\StudentCreateUseCase;
use App\Domain\Auth\Exception\Responders\API\Auth\Students\StudentAcctionResponder;

class StudentUpdateAcction extends Controller{
    private StudentAcctionResponder $StudentAcctionResponder;
    private StudentUpdateUseCase $studentUpdateUseCase;
    public function __construct(StudentAcctionResponder $StudentAcctionResponder,
                                StudentUpdateUseCase $studentUpdateUseCase){
            $this->StudentAcctionResponder = $StudentAcctionResponder;
            $this->studentUpdateUseCase = $studentUpdateUseCase;                        
    }
    public function __invoke(Request $studentRequest, string $id){
        $UpdateStudent = $this->studentUpdateUseCase->__invoke($studentRequest,$id);
        return $this->StudentAcctionResponder->__invoke($UpdateStudent);

    }
}