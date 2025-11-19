<?php

namespace Tests\Unit\Students;

use App\Domain\Auth\Domain\Entity\StudentEntity;
use App\Models\StudentModel;
use PHPUnit\Framework\TestCase;

class StudentEntityTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
    $student = new StudentModel([
        'namestd' => 'TestName',
        'datestd' => '2025-11-12',
        'codestd' => '73DCTT33',
        'class_id'=> 1
    ]);
        $entity =  new StudentEntity($student);
        $this->assertSame($student, $entity->getStudent());
    }
}
