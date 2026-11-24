<?php

namespace App\Permissions\V1;

use App\Models\User;

final class Abilities
{
    public const VIEW_AUDIT_LOG = 'audit-log:view';
    public const VIEW_OWN_AUDIT_LOG = 'audit-log:own:view';
    public const CREATE_AUDIT_LOG = 'audit-log:create';
    public const CREATE_OWN_AUDIT_LOG = 'audit-log:own:create';
    public const UPDATE_AUDIT_LOG = 'audit-log:update';
    public const UPDATE_OWN_AUDIT_LOG = 'audit-log:own:update';
    public const REPLACE_AUDIT_LOG = 'audit-log:replace';
    public const DELETE_AUDIT_LOG = 'audit-log:delete';

    public const CREATE_USER = 'user:create';
    public const UPDATE_USER = 'user:update';
    public const REPLACE_USER = 'user:replace';
    public const DELETE_USER = 'user:delete';

    public static function getAbilities(User $user): array
    {
        if ($user->role === 'mill_owner') {
            return [
                self::VIEW_AUDIT_LOG,
                self::CREATE_AUDIT_LOG,
                self::UPDATE_AUDIT_LOG,
                self::REPLACE_AUDIT_LOG,
                self::DELETE_AUDIT_LOG,
                self::CREATE_USER,
                self::UPDATE_USER,
                self::REPLACE_USER,
                self::DELETE_USER,
            ];
        }

        if ($user->role === 'mill_supervisor') {
            return [
                self::VIEW_AUDIT_LOG,
                self::CREATE_OWN_AUDIT_LOG,
                self::UPDATE_OWN_AUDIT_LOG,
            ];
        }

        // Scale clerk: principle of least privilege (own audit logs only)
        return [
            self::VIEW_OWN_AUDIT_LOG,
            self::CREATE_OWN_AUDIT_LOG,
        ];
    }
}
