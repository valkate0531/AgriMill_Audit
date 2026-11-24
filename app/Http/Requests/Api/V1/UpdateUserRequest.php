<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'data.attributes.name' => ['sometimes', 'string', 'max:255'],
            'data.attributes.email' => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'data.attributes.password' => ['sometimes', 'string', 'min:8'],
            'data.attributes.role' => ['sometimes', 'in:mill_owner,mill_supervisor,scale_clerk'],
            'data.attributes.isActive' => ['sometimes', 'boolean'],
            'data.attributes.phone' => ['sometimes', 'nullable', 'string', 'max:32'],
        ];
    }

    public function mappedAttributes(): array
    {
        $map = [
            'data.attributes.name' => 'name',
            'data.attributes.email' => 'email',
            'data.attributes.password' => 'password',
            'data.attributes.role' => 'role',
            'data.attributes.isActive' => 'is_active',
            'data.attributes.phone' => 'phone',
        ];

        $out = [];
        foreach ($map as $key => $col) {
            if ($this->has($key)) {
                $out[$col] = $this->input($key);
            }
        }

        return $out;
    }
}
