<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Filters\V1\AuditLogFilter;
use App\Http\Requests\Api\V1\ReplaceAuditLogRequest;
use App\Http\Requests\Api\V1\StoreAuditLogRequest;
use App\Http\Requests\Api\V1\UpdateAuditLogRequest;
use App\Http\Resources\V1\AuditLogResource;
use App\Models\AuditLog;
use App\Permissions\V1\Abilities;
use Illuminate\Http\JsonResponse;

class AuditLogController extends ApiController
{
    public function index(AuditLogFilter $filters)
    {
        $this->isAble('viewAny', AuditLog::class);

        $user = auth('api')->user();
        $query = AuditLog::filter($filters);

        // Principle of least privilege: scale clerks only see their own audit logs
        if (! in_array(Abilities::VIEW_AUDIT_LOG, Abilities::getAbilities($user), true)) {
            $query->where('user_id', $user->id);
        }

        if ($this->include('user')) {
            $query->with('user');
        }

        return AuditLogResource::collection($query->paginate(15));
    }

    public function store(StoreAuditLogRequest $request): AuditLogResource
    {
        $this->isAble('create', AuditLog::class);

        $user = auth('api')->user();
        $data = $request->mappedAttributes();

        // Only users with global CREATE_AUDIT_LOG can assign logs to other users
        if (! in_array(Abilities::CREATE_AUDIT_LOG, Abilities::getAbilities($user), true)) {
            $data['user_id'] = $user->id;
        } else {
            $data['user_id'] ??= $user->id;
        }

        $data['ip_address'] ??= $request->ip();
        $data['logged_at'] ??= now();

        return new AuditLogResource(AuditLog::create($data));
    }

    public function show(AuditLog $auditLog): AuditLogResource
    {
        $this->isAble('view', $auditLog);

        if ($this->include('user')) {
            $auditLog->load('user');
        }

        return new AuditLogResource($auditLog);
    }

    public function replace(ReplaceAuditLogRequest $request, AuditLog $auditLog): AuditLogResource
    {
        $this->isAble('replace', $auditLog);
        $auditLog->update($request->mappedAttributes());

        return new AuditLogResource($auditLog);
    }

    public function update(UpdateAuditLogRequest $request, AuditLog $auditLog): AuditLogResource
    {
        $this->isAble('update', $auditLog);
        $auditLog->update($request->mappedAttributes());

        return new AuditLogResource($auditLog);
    }

    public function destroy(AuditLog $auditLog): JsonResponse
    {
        $this->isAble('delete', $auditLog);
        $auditLog->delete();

        return $this->ok('Audit log successfully deleted.');
    }
}
