<?php

namespace App\Domain\Auth\UseCase\Students;


use App\Domain\Auth\Domain\Entity\StudentEntity;
use App\Domain\Auth\Infratructure\StudentRepository;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;


final class StudentShowUseCase{
    private StudentRepository $studentRepository;
    private StudentEntity $studentEntity;
    public function __construct(StudentRepository $studentRepository){
        $this->studentRepository = $studentRepository;
    }
    public function __invoke(string $id){
        $StudentShow = $this->studentRepository->show($id);
        return $StudentShow;
    }
}