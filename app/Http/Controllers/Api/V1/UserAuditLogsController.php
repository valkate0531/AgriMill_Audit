<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Filters\V1\AuditLogFilter;
use App\Http\Requests\Api\V1\ReplaceAuditLogRequest;
use App\Http\Requests\Api\V1\StoreAuditLogRequest;
use App\Http\Requests\Api\V1\UpdateAuditLogRequest;
use App\Http\Resources\V1\AuditLogResource;
use App\Models\AuditLog;
use App\Models\User;
use App\Permissions\V1\Abilities;
use Illuminate\Http\JsonResponse;

class UserAuditLogsController extends ApiController
{
    public function index(User $user, AuditLogFilter $filters)
    {
        $this->isAble('viewAny', AuditLog::class);

        $authUser = auth('api')->user();
        if (
            ! in_array(Abilities::VIEW_AUDIT_LOG, Abilities::getAbilities($authUser), true)
            && $authUser->id !== $user->id
        ) {
            return $this->error('You are not authorized to view another user\'s audit logs.', 403);
        }

        $query = AuditLog::where('user_id', $user->id)->filter($filters);

        if ($this->include('user')) {
            $query->with('user');
        }

        return AuditLogResource::collection($query->paginate(15));
    }

    public function store(StoreAuditLogRequest $request, User $user): AuditLogResource
    {
        $this->isAble('create', AuditLog::class);

        $data = $request->mappedAttributes();
        $data['user_id'] = $user->id;
        $data['ip_address'] ??= $request->ip();
        $data['logged_at'] ??= now();

        return new AuditLogResource(AuditLog::create($data));
    }

    public function replace(ReplaceAuditLogRequest $request, User $user, AuditLog $auditLog): AuditLogResource|JsonResponse
    {
        if ($auditLog->user_id !== $user->id) {
            return $this->error('Audit log does not belong to the specified user.', 404);
        }

        $this->isAble('replace', $auditLog);
        $auditLog->update($request->mappedAttributes());

        return new AuditLogResource($auditLog);
    }

    public function update(UpdateAuditLogRequest $request, User $user, AuditLog $auditLog): AuditLogResource|JsonResponse
    {
        if ($auditLog->user_id !== $user->id) {
            return $this->error('Audit log does not belong to the specified user.', 404);
        }

        $this->isAble('update', $auditLog);
        $auditLog->update($request->mappedAttributes());

        return new AuditLogResource($auditLog);
    }

    public function destroy(User $user, AuditLog $auditLog): JsonResponse
    {
        if ($auditLog->user_id !== $user->id) {
            return $this->error('Audit log does not belong to the specified user.', 404);
        }

        $this->isAble('delete', $auditLog);
        $auditLog->delete();

        return $this->ok('Audit log successfully deleted.');
    }
}
