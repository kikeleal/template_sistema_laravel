<?php 

namespace App\Services;

use App\Models\Profile;
use App\Models\User;

class ProfileApplier
{
    public static function apply(Profile $profile, User $user): void
    {
        $user->profile_id = $profile->id;
        $user->save();

        // sincroniza permisos del perfil (sin tocar roles)
        $user->syncPermissions($profile->permissions->pluck('name')->all());
    }
}