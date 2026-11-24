<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Models\AuditLog;

class AuditLogController extends ApiController
{
    public function index()
    {
        return $this->ok('Audit logs retrieved.', AuditLog::latest('logged_at')->paginate(15));
    }

    public function show(AuditLog $auditLog)
    {
        return $this->ok('Audit log retrieved.', $auditLog);
    }
}
