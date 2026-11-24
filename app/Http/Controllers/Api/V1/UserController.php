<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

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

    public function show(User $user)
    {
        if ($this->include('auditLogs')) {
            $user->load('auditLogs');
        }

        return new UserResource($user);
    }
}
