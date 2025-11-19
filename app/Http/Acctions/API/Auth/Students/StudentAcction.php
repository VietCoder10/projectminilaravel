<?php

namespace App\Http\Acctions\API\Auth\Students;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use Illuminate\Http\Request;
use App\Domain\Auth\UseCase\Students\StudentCreateUseCase;
use App\Domain\Auth\Exception\Responders\API\Auth\Students\StudentAcctionResponder;

class StudentAcction extends Controller{
    private StudentAcctionResponder $studentAcctionResponder;
    private StudentCreateUseCase $studentCreateUseCase;
    public function __construct(StudentAcctionResponder $studentAcctionResponder,
                                StudentCreateUseCase $studentCreateUseCase){
            $this->studentAcctionResponder = $studentAcctionResponder;
            $this->studentCreateUseCase = $studentCreateUseCase;
    }

    public function __invoke(StudentRequest $studentRequest){
        $stutdentCreate = $this->studentCreateUseCase->__invoke($studentRequest);
        return $this->studentAcctionResponder->__invoke($stutdentCreate);
    }
}