<?php

namespace App\Domain\Auth\UseCase\Students;

use App\Domain\Auth\Domain\Entity\StudentEntity;
use App\Domain\Auth\Infratructure\StudentRepository;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

final class StudentGetUserCase{
    private StudentRepository $studentRepository;

    public function __construct(StudentRepository $studentRepository){
        $this->studentRepository = $studentRepository;
    }

    public function __invoke(Request $request){
        $GetStudent = $this->studentRepository->get($request);  
        return $GetStudent;
    }
}