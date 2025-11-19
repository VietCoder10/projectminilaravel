<?php

namespace App\Domain\Auth\Infratructure;

use App\Components\CommonComponent;
use App\Domain\Auth\Domain\Repository\UserInterface;
use App\Http\Requests\Admin\User\StoreUserRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserInterface
{
    private User $user;
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function get($request): LengthAwarePaginator
    {
        $user = $this->user->when($request['free_word'], function ($query, $keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->orWhere('name', 'like', "%$keyword%");
            });
        });
        return $user;
    }
    public function getById(string $id): ?User
    {
        return $this->user->where('id', $id)->firstOrFail();
    }

    public function store(StoreUserRequest $request): bool
    {
        $newUser = $this->user->fill($request->only('email', 'password'));
        $newUser->password = Hash::make($request->password);
        return $newUser->save();
    }
    public function update(StoreUserRequest $request, string $id): bool
    {
        $user = $this->getById($id);
        if (!$user) {
            return false;
        }
        $user->fill($request->only('email', 'password'));
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        return $user->save();
    }
    public function destroy(string $id): bool
    {
        $user = $this->user->where('id', $id);
        if (!$user) {
            return false;
        }
        return $user->delete();
    }
    public function saveLoginHistory(): bool
    {
        $userInfo = $this->user->where('id', Auth::guard('admin')->user()->id)->first();
        $userInfo->last_login_at = Carbon::now();

        return $userInfo->save();
    }
    public function checkEmail(Request $request): bool
    {
        return !$this->user->where(function ($query) use ($request) {
            if (isset($request['id'])) {
                $query->where('id', '!=', $request['id']);
            }
            $query->where(['email' => $request['value']]);
        })->exists();
    }
}