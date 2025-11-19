<?php
 
namespace App\Http\Acctions\API\Auth\Students;

use App\Domain\Auth\Exception\Resources\API\Auth\StudentActionResource;
use App\Domain\Auth\UseCase\Students\StudentGetUserCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use Illuminate\Http\Request;
use App\Domain\Auth\UseCase\Students\StudentCreateUseCase;
use App\Domain\Auth\Exception\Responders\API\Auth\Students\StudentAcctionResponder;


class StudentGetAcction extends Controller{
    private StudentAcctionResponder $studentAcctionResponder;
    private StudentGetUserCase $studentGetUserCase;
    public function __construct( StudentAcctionResponder $studentAcctionResponder,
                                StudentGetUserCase $studentGetUserCase){
            $this->studentAcctionResponder = $studentAcctionResponder;
            $this->studentGetUserCase = $studentGetUserCase;
    }

    public function __invoke(Request $request){
        $StudentGet = $this->studentGetUserCase->__invoke($request);
        return  StudentActionResource::collection($StudentGet->getCollection());
    }

}