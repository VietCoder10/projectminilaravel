<?php

namespace App\Domain\Auth\Exception\Resources\API\Auth;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Resources\Json\JsonResource;
use PhpParser\Node\Expr\FuncCall;

class AuthAcctionResource extends JsonResource{
    public function toArray($request){
        $auth = $this->resource;
        return [
            'access_token' => $auth->getAccessToken(),
            'refresh_token' => $auth->getRefreshToken(),
            'expires_in' => $auth->getExpiresIn(),
            'token_type' => $auth->getTokenType(),
            'message' => $auth->getMessage(),
        ];
    }
}
