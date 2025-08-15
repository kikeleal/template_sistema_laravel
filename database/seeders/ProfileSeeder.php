<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use Spatie\Permission\Models\Permission;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $p = Profile::firstOrCreate(['name'=>'Capturista Junior'], ['description'=>'Alta y edición básica de catálogos']);
        $names = ['catalogs.view','catalogs.create','catalogs.update'];
        $p->permissions()->sync(Permission::whereIn('name',$names)->pluck('id'));
    }
}
