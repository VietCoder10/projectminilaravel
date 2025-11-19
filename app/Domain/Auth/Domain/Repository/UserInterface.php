<?php

namespace App\Domain\Auth\Domain\Repository;

use App\Models\User;
use App\Http\Requests\Admin\User\StoreUserRequest;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use PhpParser\Node\Expr\FuncCall;

interface UserInterface{
    public function get($request): LengthAwarePaginator;
     public function getById(string $id): ?User;

     public function store(StoreUserRequest $request): bool;
     public function update(StoreUserRequest $request, string $id):bool;
     public function destroy(string $id):bool;
     public function saveLoginHistory():bool;
     public function checkEmail(Request $request):bool;

}