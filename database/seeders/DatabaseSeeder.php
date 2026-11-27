<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WishlistItem;
use App\Notifications\NewWishNotification;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $yahilin = User::firstOrCreate(
            ['email' => 'yahilin@charmie.app'],
            [
                'name' => 'Yahilin',
                'password' => Hash::make('yahi123'),
            ]
        );

        $miguel = User::firstOrCreate(
            ['email' => 'miguel@charmie.app'],
            [
                'name' => 'Miguel',
                'password' => Hash::make('migue123'),
            ]
        );

        // Deseos de ejemplo para Yahilin
        WishlistItem::firstOrCreate(
            ['title' => 'Perfume Floral de Temporada', 'user_id' => $yahilin->id],
            [
                'store_name' => 'Sephora / Falabella',
                'product_url' => 'https://www.falabella.com',
                'image_url' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600&auto=format&fit=crop&q=80',
                'estimated_price' => 320000,
                'currency' => 'COP',
                'priority' => 'high',
                'notes' => 'Aroma dulce o jazmín, tamaño 50ml o 100ml ✨',
            ]
        );

        WishlistItem::firstOrCreate(
            ['title' => 'Bolso Bandolera Minimalista Beige', 'user_id' => $yahilin->id],
            [
                'store_name' => 'Zara',
                'product_url' => 'https://www.zara.com',
                'image_url' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600&auto=format&fit=crop&q=80',
                'estimated_price' => 199000,
                'currency' => 'COP',
                'priority' => 'high',
                'notes' => 'Color crema o beige, herrajes dorados 👜',
            ]
        );

        WishlistItem::firstOrCreate(
            ['title' => 'Cámara Instantánea Pastel', 'user_id' => $yahilin->id],
            [
                'store_name' => 'Amazon',
                'product_url' => 'https://www.amazon.com',
                'image_url' => 'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=600&auto=format&fit=crop&q=80',
                'estimated_price' => 380000,
                'currency' => 'COP',
                'priority' => 'medium',
                'notes' => 'Para nuestras fotos de viajes y recuerdos 📸',
            ]
        );

        // Deseos de ejemplo para Miguel
        WishlistItem::firstOrCreate(
            ['title' => 'Auriculares Inalámbricos Noise Cancelling', 'user_id' => $miguel->id],
            [
                'store_name' => 'Amazon',
                'product_url' => 'https://www.amazon.com',
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&auto=format&fit=crop&q=80',
                'estimated_price' => 450000,
                'currency' => 'COP',
                'priority' => 'high',
                'notes' => 'Color negro o gris espacial 🎧',
            ]
        );

        $miguelWish = WishlistItem::firstOrCreate(
            ['title' => 'Buzo Hoodie Oversize Cómodo', 'user_id' => $miguel->id],
            [
                'store_name' => 'Pull&Bear',
                'product_url' => 'https://www.pullandbear.com',
                'image_url' => 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=600&auto=format&fit=crop&q=80',
                'estimated_price' => 160000,
                'currency' => 'COP',
                'priority' => 'medium',
                'notes' => 'Talla L, color verde oliva o gris oscuro 👕',
            ]
        );

        // Notificación de bienvenida para que la campanita tenga un aviso listo
        $yahilinWish = WishlistItem::where('user_id', $yahilin->id)->first();
        if ($yahilinWish) {
            $miguel->notify(new NewWishNotification($yahilinWish, $yahilin));
        }
        if ($miguelWish) {
            $yahilin->notify(new NewWishNotification($miguelWish, $miguel));
        }
    }
}
