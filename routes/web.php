<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RouletteController;
use App\Http\Controllers\ScraperController;
use App\Http\Controllers\WishlistController;
use App\Mail\NewWishAddedMail;
use App\Models\User;
use App\Models\WishlistItem;
use Illuminate\Support\Facades\Route;

// Rutas de autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/quick-login/{user}', [AuthController::class, 'quickLogin'])->name('login.quick');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas para la pareja
Route::middleware(['auth', 'prevent-back'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('wishlist.index');
    });

    // Gestión de Deseos y Vistas
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::put('/wishlist/{item}', [WishlistController::class, 'update'])->name('wishlist.update');
    Route::delete('/wishlist/{item}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');

    // Modo Secreto Anti-Spoilers (Reservar/Comprar)
    Route::post('/wishlist/{item}/reserve', [WishlistController::class, 'toggleReserve'])->name('wishlist.reserve');

    // Scraper de links (OpenGraph preview)
    Route::post('/api/scrape-link', [ScraperController::class, 'preview'])->name('scrape.preview');

    // La Ruleta de la Indecisión
    Route::get('/roulette', [RouletteController::class, 'index'])->name('roulette.index');

    // Notificaciones In-App
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');

    // Gestión de Perfil
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::put('/profile/email', [ProfileController::class, 'updateEmail'])->name('profile.email');

    // Previsualizar el diseño del correo navideño en el navegador
    Route::get('/preview-mail', function () {
        $item = WishlistItem::first() ?? new WishlistItem([
            'title' => 'Perfume Floral de Temporada',
            'store_name' => 'Sephora',
            'product_url' => 'https://sephora.com',
            'image_url' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600',
            'estimated_price' => 320000,
            'currency' => 'COP',
            'notes' => 'Aroma jazmín o vainilla, 50ml ✨',
        ]);
        $author = User::first() ?? new User(['name' => 'Yahilin']);

        return new NewWishAddedMail($item, $author);
    })->name('mail.preview');
});
