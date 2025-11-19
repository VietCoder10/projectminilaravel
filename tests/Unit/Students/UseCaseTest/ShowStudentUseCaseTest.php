<?php

namespace Tests\Unit\Students\UseCaseTest;

use App\Domain\Auth\Infratructure\StudentRepository;
use App\Domain\Auth\UseCase\Students\StudentShowUseCase;
use App\Models\StudentModel;
use Mockery;
use PHPUnit\Framework\TestCase;

class ShowStudentUseCaseTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
            $student = new StudentModel([
            'student_id' => 1,
            'namestd' => 'TestName',
            'codestd' => '73DCTT33',
            'class_id'=> 1
            ]);
            $repoRock = Mockery::mock(StudentRepository::class);
            $repoRock->shouldReceive('show')->once()->with(1)->andReturn($student);
            $useCase = new StudentShowUseCase($repoRock);
            $result  = $useCase->__invoke(1);
            $this->assertSame($result,$student);
            $this->assertTrue(true);
    }
}
