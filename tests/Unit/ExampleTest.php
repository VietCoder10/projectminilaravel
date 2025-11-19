<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Exceptions\InvalidOrderException;
use Illuminate\Support\Facades\Exceptions;
use App\Models\User;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');
 
        $response->assertStatus(200);
    }

    //Tùy chỉnh tiêu đề yêu cầu
     public function test_interacting_with_headers(): void
    {
        $response = $this->withHeaders([
            'X-Header' => 'Value',
        ])->post('/user', ['name' => 'Sally']);
 
        $response->assertStatus(201);
    }
    //Cookie

    public function test_interacting_with_cookies(): void
    {
        $response = $this->withCookie('color', 'blue')->get('/');
 
        $response = $this->withCookies([
            'color' => 'blue',
            'name' => 'Taylor',
        ])->get('/');
 
        //
    }
    //Session / Authentication
    public function test_interacting_with_the_session(): void
    {
        $response = $this->withSession(['banned' => false])->get('/');
 
        //
    }

    public function test_an_action_that_requires_authentication(): void
    {
        $user = User::factory()->create();
 
        $response = $this->actingAs($user)
            ->withSession(['banned' => false])
            ->get('/');
 
        //
    }

    //Debugging Responses
    public function test_basic_test(): void
    {
        $response = $this->get('/');
 
        $response->dump();
        $response->dumpHeaders();
        $response->dumpSession();
    }

    //Alternatively, you may use the dd, ddHeaders, ddBody, ddJson, and ddSession methods to dump information about the response and then stop execution:
      public function test_basic_test1(): void
    {
        $response = $this->get('/');
 
        $response->dd();
        $response->ddHeaders();
        $response->ddBody();
        $response->ddJson();
        $response->ddSession();
    }  

    //Kiểm tra API JSON
    public function test_making_an_api_request(): void
    {
        $response = $this->postJson('/api/user', ['name' => 'Sally']);
 
        $response
            ->assertStatus(201)
            ->assertJson([
                'created' => true,
            ]);
    }
    
    public function test_exception_is_thrown(): void
    {
        Exceptions::fake();
 
        $response = $this->get('/');
 
        // Assert an exception was thrown...
        Exceptions::assertReported(InvalidOrderException::class);
 
        // Assert against the exception...
        Exceptions::assertReported(function (InvalidOrderException $e) {
            return $e->getMessage() === 'The order was invalid.';
        });
    }

    

}
