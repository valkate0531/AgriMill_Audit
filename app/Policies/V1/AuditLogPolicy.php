<?php

namespace App\Policies\V1;

use App\Models\AuditLog;
use App\Models\User;
use App\Permissions\V1\Abilities;

class AuditLogPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array(Abilities::VIEW_AUDIT_LOG, Abilities::getAbilities($user), true)
            || in_array(Abilities::VIEW_OWN_AUDIT_LOG, Abilities::getAbilities($user), true);
    }

    public function view(User $user, AuditLog $auditLog): bool
    {
        $abilities = Abilities::getAbilities($user);

        if (in_array(Abilities::VIEW_AUDIT_LOG, $abilities, true)) {
            return true;
        }

        return in_array(Abilities::VIEW_OWN_AUDIT_LOG, $abilities, true)
            && $user->id === $auditLog->user_id;
    }

    public function create(User $user): bool
    {
        $abilities = Abilities::getAbilities($user);

        return in_array(Abilities::CREATE_AUDIT_LOG, $abilities, true)
            || in_array(Abilities::CREATE_OWN_AUDIT_LOG, $abilities, true);
    }

    public function update(User $user, AuditLog $auditLog): bool
    {
        $abilities = Abilities::getAbilities($user);

        if (in_array(Abilities::UPDATE_AUDIT_LOG, $abilities, true)) {
            return true;
        }

        return in_array(Abilities::UPDATE_OWN_AUDIT_LOG, $abilities, true)
            && $user->id === $auditLog->user_id;
    }

    public function replace(User $user, AuditLog $auditLog): bool
    {
        return in_array(Abilities::REPLACE_AUDIT_LOG, Abilities::getAbilities($user), true);
    }

    public function delete(User $user, AuditLog $auditLog): bool
    {
        return in_array(Abilities::DELETE_AUDIT_LOG, Abilities::getAbilities($user), true);
    }
}
