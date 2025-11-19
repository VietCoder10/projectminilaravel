<?php

namespace Tests\Unit\Students\UseCaseTest;

use App\Domain\Auth\Infratructure\StudentRepository;
use App\Domain\Auth\UseCase\Students\StudentDeleteUseCase;
use App\Models\StudentModel;
use Illuminate\Database\Eloquent\Model;
use Mockery;
use PHPUnit\Framework\TestCase;

class DeleteStudentUseCaseTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $repoRock = Mockery::mock(StudentRepository::class);
        $repoRock->shouldReceive('destroy')->once()->with(1)->andReturn(true);
        $usecase =new StudentDeleteUseCase($repoRock);
        $result = $usecase->__invoke(1);
        $this->assertTrue($result);
        $this->assertTrue(true);
    }
    
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
