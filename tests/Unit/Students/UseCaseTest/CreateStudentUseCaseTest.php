<?php

namespace Tests\Unit\Students\UseCaseTest;

use App\Domain\Auth\Infratructure\StudentRepository;
use App\Domain\Auth\UseCase\Students\StudentCreateUseCase;
use App\Http\Requests\StudentRequest;
use App\Models\StudentModel;
use Mockery;
use PHPUnit\Framework\TestCase;

class CreateStudentUseCaseTest extends TestCase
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
        //Mock repository

        $repoMock = Mockery::mock(StudentRepository::class);
        $repoMock->shouldReceive('store')->once()->andReturn($student);

        //Mock StudentRequest (Chỉ cần truyền qua, không dùng dữ liệu thật)
        $requestMock = Mockery::mock(StudentRequest::class);
        //Khởi tại UseCase
        $useCase = new StudentCreateUseCase($repoMock);

        $result = $useCase->__invoke($requestMock);

        $this->assertSame($student, $result->getStudent());

        $this->assertTrue(true);
    }
        protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
