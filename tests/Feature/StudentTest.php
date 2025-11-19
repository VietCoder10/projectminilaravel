<?php

namespace Tests\Feature;

use App\Models\Classes;
use App\Models\StudentModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_example(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_student_index_page_shows_students()
    {
        
        $student = StudentModel::factory()->create();

        $response = $this->get('/students');
        $response->assertStatus(200);

       
        $response->assertSee($student->namestd);
    }
}
