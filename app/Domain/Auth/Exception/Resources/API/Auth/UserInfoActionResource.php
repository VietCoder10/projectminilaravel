<?php
//Reponder sẽ gọi Resurces để định nghĩa dữ liệu

namespace App\Domain\Auth\Exception\Resources\API\Auth;

use Illuminate\Http\Resources\Json\JsonResource;

class UserInfoActionResource extends JsonResource
{
    /**
     * Transform resource into an array
     * 
     *
     * @return array<string, mixed>
     */

    public function toArray($request) {
        $user = $this->resource['user_info']; //Lấy dữ liệu từ Responder
        return [
            'user_info'=>[
                'id' => $user->id,
                'name' =>$user->name,
                'email'=>$user->email,
            ]
        ];
    }
}
