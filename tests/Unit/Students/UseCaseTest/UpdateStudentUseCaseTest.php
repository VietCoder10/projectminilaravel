<?php

namespace Tests\Unit\Students\UseCaseTest;

use App\Domain\Auth\Infratructure\StudentRepository;
use App\Domain\Auth\UseCase\Students\StudentUpdateUseCase;
use App\Http\Requests\StudentRequest;
use App\Models\StudentModel;
use Illuminate\Http\Request;
use Mockery;
use PHPUnit\Framework\TestCase;

class UpdateStudentUseCaseTest extends TestCase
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

        $repoRock = Mockery::mock( StudentRepository::class);
        $repoRock->shouldReceive('update')->once()->andReturn($student);

        $request = new Request([
            'namestd' => 'TestName',
            'datestd' => '2025-11-12',
            'codestd' => '73DCTT33',
            'class_id'=> 1
        ]);
        $UpdateUseCase = new StudentUpdateUseCase($repoRock);
        $result = $UpdateUseCase->__invoke($request,1);
        $this->assertSame($student,$result->getStudent());
        $this->assertTrue(true);
    }
}
