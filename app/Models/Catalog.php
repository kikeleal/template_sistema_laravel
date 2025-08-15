<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catalog extends Model
{
    protected $fillable = ['slug','name','description','is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function items() {
        return $this->hasMany(CatalogItem::class);
    }
}
