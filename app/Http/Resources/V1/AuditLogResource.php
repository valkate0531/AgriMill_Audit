<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuditLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'audit_log',
            'id' => $this->id,
            'attributes' => [
                'action' => $this->action,
                'description' => $this->description,
                'ip_address' => $this->ip_address,
                'logged_at' => $this->logged_at?->toIso8601String(),
                $this->mergeWhen(! $request->routeIs('v1.audit-logs.index'), [
                    'subject_type' => $this->subject_type,
                    'subject_id' => $this->subject_id,
                    'metadata' => $this->metadata,
                    'created_at' => $this->created_at?->toIso8601String(),
                    'updated_at' => $this->updated_at?->toIso8601String(),
                ]),
            ],
            'relationships' => [
                'user' => [
                    'data' => $this->user_id ? [
                        'type' => 'user',
                        'id' => $this->user_id,
                    ] : null,
                ],
            ],
            'includes' => new UserResource($this->whenLoaded('user')),
            'links' => [
                'self' => route('v1.audit-logs.show', ['audit_log' => $this->id]),
            ],
        ];
    }
}
