<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description'])]
class Category extends Model
{
    // Une catégorie contient PLUSIEURS plats
    public function dishes(): HasMany
    {
        return $this->hasMany(Dish::class);
    }
}
