<?php

namespace App\Http\Requests\Api\V1;

class StoreAuditLogRequest extends BaseAuditLogRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'data.attributes.action' => ['required', 'string', 'max:64'],
            'data.attributes.description' => ['required', 'string', 'max:1000'],
            'data.attributes.subjectType' => ['nullable', 'string', 'max:255'],
            'data.attributes.subjectId' => ['nullable', 'integer'],
            'data.attributes.metadata' => ['nullable', 'array'],
            'data.attributes.ipAddress' => ['nullable', 'ip'],
            'data.attributes.loggedAt' => ['nullable', 'date'],
        ];

        if ($this->routeIs('v1.audit-logs.store')) {
            $rules['data.relationships.user.data.id'] = ['nullable', 'integer', 'exists:users,id'];
        }

        return $rules;
    }
}
