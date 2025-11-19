<?php

namespace App\Domain\Auth\UseCase\Students;

use App\Domain\Auth\Domain\Entity\StudentEntity;
use App\Domain\Auth\Infratructure\StudentRepository;
use App\Http\Requests\StudentRequest;
use PhpParser\Node\Expr\FuncCall;

final class StudentCreateUseCase{

    private StudentRepository $studentRepository;

    public function __construct(StudentRepository $studentRepository){
        $this->studentRepository = $studentRepository;
    }
    public function __invoke(StudentRequest $request){
        $student = $this->studentRepository->store($request);
        return new StudentEntity(student: $student);
    }
}