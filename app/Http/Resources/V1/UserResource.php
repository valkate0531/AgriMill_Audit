<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'user',
            'id' => $this->id,
            'attributes' => [
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
                'is_active' => $this->is_active,
                $this->mergeWhen($request->routeIs('v1.users.*'), [
                    'phone' => $this->phone,
                    'created_at' => $this->created_at?->toIso8601String(),
                    'updated_at' => $this->updated_at?->toIso8601String(),
                ]),
            ],
            'includes' => AuditLogResource::collection($this->whenLoaded('auditLogs')),
            'links' => [
                'self' => route('v1.users.show', ['user' => $this->id]),
            ],
        ];
    }
}
