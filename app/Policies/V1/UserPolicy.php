<?php

namespace App\Policies\V1;

use App\Models\User;
use App\Permissions\V1\Abilities;

class UserPolicy
{
    public function store(User $user): bool
    {
        return in_array(Abilities::CREATE_USER, Abilities::getAbilities($user), true);
    }

    public function update(User $user, User $target): bool
    {
        return in_array(Abilities::UPDATE_USER, Abilities::getAbilities($user), true);
    }

    public function replace(User $user, User $target): bool
    {
        return in_array(Abilities::REPLACE_USER, Abilities::getAbilities($user), true);
    }

    public function delete(User $user, User $target): bool
    {
        return in_array(Abilities::DELETE_USER, Abilities::getAbilities($user), true)
            && $user->id !== $target->id;
    }
}
