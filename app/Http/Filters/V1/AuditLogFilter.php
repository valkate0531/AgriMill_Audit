<?php

namespace App\Http\Filters\V1;

use Illuminate\Database\Eloquent\Builder;

class AuditLogFilter extends QueryFilter
{
    protected array $sortable = [
        'id',
        'action',
        'ipAddress' => 'ip_address',
        'loggedAt' => 'logged_at',
        'createdAt' => 'created_at',
    ];

    public function action(string $value): Builder
    {
        return $this->builder->whereIn('action', array_map('trim', explode(',', $value)));
    }

    public function userId(string $value): Builder
    {
        return $this->builder->whereIn('user_id', array_map('intval', explode(',', $value)));
    }

    public function ipAddress(string $value): Builder
    {
        return $this->builder->where('ip_address', 'like', "%{$value}%");
    }

    public function search(string $value): Builder
    {
        return $this->builder->where(function (Builder $q) use ($value) {
            $q->where('action', 'like', "%{$value}%")
                ->orWhere('description', 'like', "%{$value}%")
                ->orWhere('ip_address', 'like', "%{$value}%");
        });
    }

    public function loggedAt(string $value): Builder
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('logged_at', [$dates[0], $dates[1]]);
        }

        return $this->builder->whereDate('logged_at', $value);
    }

    public function include(string $value): Builder
    {
        return $this->builder->with(array_map('trim', explode(',', $value)));
    }
}
