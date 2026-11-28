<?php

use App\Models\WishlistItem;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Limpia los productos de prueba iniciales para dejar las listas limpias en producción.
     */
    public function up(): void
    {
        $demoTitles = [
            'Perfume Floral de Temporada',
            'Bolso Bandolera Minimalista Beige',
            'Cámara Instantánea Pastel',
            'Auriculares Inalámbricos Noise Cancelling',
            'Buzo Hoodie Oversize Cómodo',
        ];

        WishlistItem::whereIn('title', $demoTitles)->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Limpieza de datos demo, no requiere reversión
    }
};
