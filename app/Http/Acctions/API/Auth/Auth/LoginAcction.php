<?php

namespace App\Http\Acctions\API\Auth\Auth;
use App\Domain\Auth\Exception\Resources\API\Auth\AuthAcctionResource;
use App\Domain\Auth\UseCase\Auth\LoginUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use App\Domain\Auth\Exception\Responders\API\Auth\AuthAcctionResponder;

class LoginAcction extends Controller{
    private LoginUseCase $loginUseCase;
    private AuthAcctionResponder $AuthAcctionResponder;

    public function __construct(LoginUseCase $loginUseCase,AuthAcctionResponder $AuthAcctionResponder){
        $this->loginUseCase = $loginUseCase;
        $this->AuthAcctionResponder = $AuthAcctionResponder;

    }
    public function __invoke(LoginRequest $loginRequest){
        $Login = $this->loginUseCase->__invoke($loginRequest);
        return $this->AuthAcctionResponder->__invoke($Login);
    }
}