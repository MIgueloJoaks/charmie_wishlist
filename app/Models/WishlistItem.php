<?php

namespace App\Models;

use App\Enums\Priority;
use Database\Factories\WishlistItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'title',
    'store_name',
    'product_url',
    'image_url',
    'estimated_price',
    'currency',
    'priority',
    'notes',
    'reserved_by_id',
    'reserved_at',
])]
class WishlistItem extends Model
{
    /** @use HasFactory<WishlistItemFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'priority' => Priority::class,
            'estimated_price' => 'decimal:2',
            'reserved_at' => 'datetime',
        ];
    }

    /**
     * The owner of this wishlist item.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The user who secretly reserved this item.
     */
    public function reservedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reserved_by_id');
    }

    /**
     * Determine if this item has been reserved.
     */
    public function isReserved(): bool
    {
        return $this->reserved_by_id !== null;
    }

    /**
     * Check if reserved specifically by a given user.
     */
    public function isReservedBy(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        return $this->reserved_by_id === $user->id;
    }
}
