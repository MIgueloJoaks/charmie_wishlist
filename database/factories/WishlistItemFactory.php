<?php

namespace Database\Factories;

use App\Enums\Priority;
use App\Models\User;
use App\Models\WishlistItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WishlistItem>
 */
class WishlistItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->words(3, true),
            'store_name' => fake()->company(),
            'product_url' => fake()->url(),
            'image_url' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600',
            'estimated_price' => fake()->randomFloat(2, 50000, 500000),
            'currency' => 'COP',
            'priority' => fake()->randomElement(Priority::cases()),
            'notes' => fake()->sentence(),
            'reserved_by_id' => null,
            'reserved_at' => null,
        ];
    }
}
