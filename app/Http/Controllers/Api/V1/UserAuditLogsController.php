<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Filters\V1\AuditLogFilter;
use App\Http\Resources\V1\AuditLogResource;
use App\Models\AuditLog;
use App\Models\User;

class UserAuditLogsController extends ApiController
{
    public function index(User $user, AuditLogFilter $filters)
    {
        $query = AuditLog::where('user_id', $user->id)->filter($filters);

        if ($this->include('user')) {
            $query->with('user');
        }

        return AuditLogResource::collection($query->paginate(15));
    }
}
