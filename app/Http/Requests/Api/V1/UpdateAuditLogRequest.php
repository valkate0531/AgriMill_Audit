<?php

namespace App\Http\Requests\Api\V1;

class UpdateAuditLogRequest extends BaseAuditLogRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data.attributes.action' => ['sometimes', 'string', 'max:64'],
            'data.attributes.description' => ['sometimes', 'string', 'max:1000'],
            'data.attributes.subjectType' => ['sometimes', 'nullable', 'string', 'max:255'],
            'data.attributes.subjectId' => ['sometimes', 'nullable', 'integer'],
            'data.attributes.metadata' => ['sometimes', 'nullable', 'array'],
            'data.attributes.ipAddress' => ['sometimes', 'nullable', 'ip'],
            'data.attributes.loggedAt' => ['sometimes', 'date'],
            'data.relationships.user.data.id' => ['sometimes', 'nullable', 'integer', 'exists:users,id'],
        ];
    }
}
