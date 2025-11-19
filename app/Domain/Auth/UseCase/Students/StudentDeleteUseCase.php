<?php
namespace App\Domain\Auth\UseCase\Students;


use App\Domain\Auth\Domain\Entity\StudentEntity;
use App\Domain\Auth\Infratructure\StudentRepository;
use App\Http\Requests\StudentRequest;

final class StudentDeleteUseCase{
    private StudentRepository $studentRepository;
    public function __construct(StudentRepository $studentRepository){
        $this->studentRepository = $studentRepository;
    }

    public function __invoke(string $id){
        return $StudentDelete = $this->studentRepository->destroy($id);

    }
}