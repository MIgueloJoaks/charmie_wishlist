<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'avatar_url'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Wishlist items owned by this user.
     */
    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class, 'user_id');
    }

    /**
     * Items reserved/bought in secret by this user.
     */
    public function reservedItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class, 'reserved_by_id');
    }

    /**
     * Get the partner user (the other member of the couple).
     */
    public function partner(): ?User
    {
        return static::query()->where('id', '!=', $this->id)->first();
    }
}
