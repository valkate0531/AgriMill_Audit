<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class BaseAuditLogRequest extends FormRequest
{
    public function mappedAttributes(array $otherAttributes = []): array
    {
        $attributeMap = array_merge([
            'data.attributes.action' => 'action',
            'data.attributes.description' => 'description',
            'data.attributes.subjectType' => 'subject_type',
            'data.attributes.subjectId' => 'subject_id',
            'data.attributes.metadata' => 'metadata',
            'data.attributes.ipAddress' => 'ip_address',
            'data.attributes.loggedAt' => 'logged_at',
            'data.relationships.user.data.id' => 'user_id',
        ], $otherAttributes);

        $attributesToUpdate = [];

        foreach ($attributeMap as $key => $attribute) {
            if ($this->has($key)) {
                $attributesToUpdate[$attribute] = $this->input($key);
            }
        }

        return $attributesToUpdate;
    }

    public function messages(): array
    {
        return [
            'data.attributes.action.required' => 'The audit action is required.',
            'data.attributes.description.required' => 'The audit description is required.',
        ];
    }
}
