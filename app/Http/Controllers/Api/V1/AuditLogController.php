<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Filters\V1\AuditLogFilter;
use App\Http\Requests\Api\V1\ReplaceAuditLogRequest;
use App\Http\Requests\Api\V1\StoreAuditLogRequest;
use App\Http\Requests\Api\V1\UpdateAuditLogRequest;
use App\Http\Resources\V1\AuditLogResource;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;

class AuditLogController extends ApiController
{
    public function index(AuditLogFilter $filters)
    {
        $query = AuditLog::filter($filters);

        if ($this->include('user')) {
            $query->with('user');
        }

        return AuditLogResource::collection($query->paginate(15));
    }

    public function store(StoreAuditLogRequest $request): AuditLogResource
    {
        $data = $request->mappedAttributes();
        $data['user_id'] ??= auth('api')->id();
        $data['ip_address'] ??= $request->ip();
        $data['logged_at'] ??= now();

        return new AuditLogResource(AuditLog::create($data));
    }

    public function show(AuditLog $auditLog): AuditLogResource
    {
        if ($this->include('user')) {
            $auditLog->load('user');
        }

        return new AuditLogResource($auditLog);
    }

    public function replace(ReplaceAuditLogRequest $request, AuditLog $auditLog): AuditLogResource
    {
        $auditLog->update($request->mappedAttributes());

        return new AuditLogResource($auditLog);
    }

    public function update(UpdateAuditLogRequest $request, AuditLog $auditLog): AuditLogResource
    {
        $auditLog->update($request->mappedAttributes());

        return new AuditLogResource($auditLog);
    }

    public function destroy(AuditLog $auditLog): JsonResponse
    {
        $auditLog->delete();

        return $this->ok('Audit log successfully deleted.');
    }
}
