<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $permisos = [
            // permisos base del sistema
            'users.view', 'users.create', 'users.update', 'users.delete',
            'roles.view', 'roles.create', 'roles.update', 'roles.delete',
            'permissions.view', 'permissions.assign',
            // módulos de ejemplo (catálogos, etc.)
            'catalogs.view', 'catalogs.create', 'catalogs.update', 'catalogs.delete',
            'modules.configure',
        ];

        foreach ($permisos as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        // Roles base
        $roles = [
            'superadmin'   => $permisos, // todo
            'admin'        => ['users.view','users.create','users.update','roles.view','catalogs.*','modules.configure'],
            'supervisor'   => ['users.view','catalogs.view','catalogs.update'],
            'capturista'   => ['catalogs.view','catalogs.create','catalogs.update'],
            'director'     => ['users.view','roles.view','catalogs.view'],
            'mod_admin'    => ['modules.configure'],
        ];

        foreach ($roles as $rol => $perms) {
            $r = Role::firstOrCreate(['name' => $rol, 'guard_name' => 'web']);
            if ($perms === $permisos) {
                $r->syncPermissions(Permission::all());
            } else {
                // permite comodín tipo 'catalogs.*'
                $expandidos = collect($perms)->flatMap(function ($pat) {
                    if (str_ends_with($pat, '.*')) {
                        $prefix = substr($pat, 0, -2);
                        return Permission::where('name','like',"$prefix.%")->pluck('name');
                    }
                    return [$pat];
                })->all();
                $r->syncPermissions($expandidos);
            }
        }

        // Asignar súper admin al primer usuario que ya creaste
        $user = User::first(); // o busca por tu correo
        if ($user && !$user->hasRole('superadmin')) {
            $user->assignRole('superadmin');
        }
    }
}