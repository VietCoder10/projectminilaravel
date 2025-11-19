<?php   
namespace App\Domain\Auth\UseCase\Auth;

use App\Domain\Auth\Domain\Entity\AuthEntity;
use App\Domain\Auth\Domain\Entity\UserEntity;
use App\Domain\Auth\Exception\Resources\API\Auth\AuthAcctionResource;
use App\Domain\Auth\Infratructure\AuthRepository;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\FuncCall;

final class LoginUseCase{
    private AuthRepository $authRepository;
    public function __construct(AuthRepository $authRepository){
        $this->authRepository  = $authRepository;
    }
    public function __invoke(LoginRequest $request){
        return $this->authRepository->login($request);
    }
}
