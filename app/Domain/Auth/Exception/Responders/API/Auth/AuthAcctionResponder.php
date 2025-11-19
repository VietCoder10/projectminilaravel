<?php
namespace App\Domain\Auth\Exception\Responders\API\Auth;

use App\Domain\Auth\Domain\Entity\AuthEntity;
use App\Domain\Auth\Exception\Resources\API\Auth\AuthAcctionResource;

final class AuthAcctionResponder{
    public function __invoke(AuthEntity $authEntity){
          return new AuthAcctionResource($authEntity);  
    }

}