<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserController extends ApiController
{
    public function index()
    {
        $query = User::query();

        if ($this->include('auditLogs')) {
            $query->with('auditLogs');
        }

        return UserResource::collection($query->paginate(15));
    }

    public function store(StoreUserRequest $request): UserResource
    {
        $this->isAble('store', User::class);

        return new UserResource(User::create($request->mappedAttributes()));
    }

    public function show(User $user): UserResource
    {
        if ($this->include('auditLogs')) {
            $user->load('auditLogs');
        }

        return new UserResource($user);
    }

    public function update(UpdateUserRequest $request, User $user): UserResource
    {
        $this->isAble('update', $user);
        $user->update($request->mappedAttributes());

        return new UserResource($user);
    }

    public function destroy(User $user): JsonResponse
    {
        $this->isAble('delete', $user);
        $user->delete();

        return $this->ok('User successfully deleted.');
    }
}
