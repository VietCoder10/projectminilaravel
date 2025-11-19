<?php 

namespace App\Domain\Auth\UseCase\Students;

use App\Domain\Auth\Domain\Entity\StudentEntit;
use App\Domain\Auth\Domain\Entity\StudentEntity;
use App\Domain\Auth\Infratructure\StudentRepository;
use App\Http\Requests\StudentRequest;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

final class StudentUpdateUseCase{
    private StudentRepository $studentRepository;
    public function __construct(StudentRepository $studentRepository){
        $this->studentRepository = $studentRepository;
    }
    public function __invoke(Request $request, string $id){
        $UpdateStudent = $this->studentRepository->update($request, $id);
        return new StudentEntity($UpdateStudent);
    }
}