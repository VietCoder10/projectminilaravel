<?php   
namespace App\Domain\Auth\Exception\Responders\API\Auth\Students;

use App\Domain\Auth\Domain\Entity\StudentEntity;

use App\Domain\Auth\Exception\Resources\API\Auth\StudentActionResource;

final class StudentAcctionResponder{
    public function __invoke(StudentEntity $student){
        $resourceStd = $this->makeStudentResource($student);
        return new StudentActionResource($resourceStd);
    }

    public function makeStudentResource(StudentEntity $studentEntity){
        return [
            'student_info' => $studentEntity->getStudent(),
        ];

    }
}