<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    // Un plat reçoit PLUSIEURS avis
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Adresse de la photo : fichier du disque public (storage/dishes/…)
     * ou image par défaut. Utilisation dans les vues : $dish->image_url
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image
            ? asset('storage/' . $this->image)
            : asset('img/dishes/placeholder.jpg'));
    }
}
