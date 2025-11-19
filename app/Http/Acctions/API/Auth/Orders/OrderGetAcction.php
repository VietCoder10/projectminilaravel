<?php
namespace App\Http\Acctions\API\Auth\Orders;

use App\Domain\Auth\Exception\Resources\API\Auth\OrderResource;
use App\Domain\Auth\Exception\Responders\API\Auth\OrderResponder;
use App\Domain\Auth\UseCase\Orders\OrderGetUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use Illuminate\Http\Request;


class OrderGetAcction extends Controller{
    private OrderGetUseCase $orderGetUseCase;
    private OrderResponder $orderResponder;
    public function __construct(OrderGetUseCase $orderGetUseCase,OrderResponder $orderResponder){
        $this->orderGetUseCase = $orderGetUseCase;
        $this->orderResponder = $orderResponder;
    }
    public function __invoke(Request $orderRequest){
        $free_word = $orderRequest->input('free_word');
        $orders = $this->orderGetUseCase->__invoke( $free_word);
        return OrderResource::collection($orders);
    }

}