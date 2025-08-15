<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;

class Profile extends Model
{
    protected $fillable = ['name','description'];

    public function permissions() {
        return $this->belongsToMany(Permission::class, 'permission_profile');
    }
}