<?php

namespace Tests\Unit\Students\UseCaseTest;

use App\Domain\Auth\Infratructure\StudentRepository;
use App\Domain\Auth\UseCase\Students\StudentGetUserCase;
use App\Http\Requests\StudentRequest;
use App\Models\StudentModel;
use Illuminate\Pagination\LengthAwarePaginator;
use Mockery;
use PHPUnit\Framework\TestCase;

class GetStudentUseCaseTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {

        $student = new LengthAwarePaginator([],0,5); 
        $repoRock = Mockery::mock(StudentRepository::class);

        $repoRock->shouldReceive('get')->once()->andReturn($student);

        $useCase = new StudentGetUserCase($repoRock);
        $request = new StudentRequest(['free_word'=>'T']);
        $result = $useCase->__invoke($request);
        $this->assertSame($student,$result);
        
        $this->assertTrue(true);
    }
}
