<?php

namespace App\Http\Acctions\API\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Domain\Auth\UseCase\UserInforUseCase;
use App\Domain\Auth\Exception\Responders\API\Auth\UserInfoActionResponder;

class UserInfoAcction extends Controller
{
    /**
     * Handle the incoming request.
     */
    private UserInforUseCase $userInforUseCase;
    private UserInfoActionResponder $userInfoActionResponder;
    public function __construct(UserInforUseCase $userInforUseCase,
                                UserInfoActionResponder $userInfoActionResponder){
            $this->userInforUseCase = $userInforUseCase;
            $this->userInfoActionResponder = $userInfoActionResponder;                      
     }
    public function __invoke(Request $request)
    {
        $userInfo = $this->userInforUseCase->__invoke();
        //
        return $this->userInfoActionResponder->__invoke(userEntity:$userInfo);
    }
}
