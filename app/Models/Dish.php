<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'category_id',
    'name',
    'description',
    'price',
    'stock',
    'image',
    'allergens',
    'is_spicy',
])]
class Dish extends Model
{
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_spicy' => 'boolean',
        ];
    }

    // Un plat appartient à UNE catégorie
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
