<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Filters\V1\AuditLogFilter;
use App\Http\Resources\V1\AuditLogResource;
use App\Models\AuditLog;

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

    public function show(AuditLog $auditLog)
    {
        if ($this->include('user')) {
            $auditLog->load('user');
        }

        return new AuditLogResource($auditLog);
    }
}
