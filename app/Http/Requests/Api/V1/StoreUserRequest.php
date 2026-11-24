<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data.attributes.name' => ['required', 'string', 'max:255'],
            'data.attributes.email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'data.attributes.password' => ['required', 'string', 'min:8'],
            'data.attributes.role' => ['required', 'in:mill_owner,mill_supervisor,scale_clerk'],
            'data.attributes.isActive' => ['sometimes', 'boolean'],
            'data.attributes.phone' => ['nullable', 'string', 'max:32'],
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
