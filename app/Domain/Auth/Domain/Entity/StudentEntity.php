<?php

namespace App\Domain\Auth\Domain\Entity;

use App\Models\StudentModel;

class StudentEntity{
    private StudentModel $student;
    public function __construct(StudentModel $student){
        $this->setStudent($student);
    }
    public function setStudent(StudentModel $student){
        $this->student = $student;
    }
    public function getStudent(){
        return $this->student;
    }
}