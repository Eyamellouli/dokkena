<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// user_id, status et total ne sont PAS remplissables : ils sont fixés par l'application
#[Fillable(['mode', 'address', 'table_number', 'phone', 'note'])]
class Order extends Model
{
    /** Modes de retrait : valeur en base => libellé affiché */
    public const MODES = [
        'delivery' => 'Livraison à domicile',
        'pickup' => 'À emporter',
        'dine_in' => 'Sur place',
    ];

    /** Nombre de tables du restaurant */
    public const TABLES = 20;

    /** Étapes d'une commande : valeur en base => libellé affiché */
    public const STATUSES = [
        'received' => 'Reçue',
        'preparing' => 'En préparation',
        'ready' => 'Prête',
        'completed' => 'Terminée',
        'cancelled' => 'Annulée',
    ];

    protected function casts(): array
    {
        return ['total' => 'decimal:2', 'table_number' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** Classe CSS de la pastille de statut (même palette sur le site et dans l'espace gestion) */
    public function statusBadge(): string
    {
        return match ($this->status) {
            'received' => 'badge-blue',
            'preparing' => 'badge-terracotta',
            'ready' => 'badge-olive',
            default => 'badge-grey',
        };
    }

    public function modeLabel(): string
    {
        $label = self::MODES[$this->mode] ?? $this->mode;

        return $this->mode === 'dine_in' ? "$label · table {$this->table_number}" : $label;
    }
}
