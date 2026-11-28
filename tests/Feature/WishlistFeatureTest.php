<?php

namespace Tests\Feature;

use App\Enums\Priority;
use App\Models\User;
use App\Models\WishlistItem;
use App\Notifications\NewWishNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WishlistFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $response = $this->get('/wishlist');

        $response->assertRedirect(route('login'));
    }

    public function test_quick_login_requires_password_and_authenticates(): void
    {
        $user = User::factory()->create([
            'name' => 'Yahilin',
            'email' => 'yahilin@charmie.app',
            'password' => Hash::make('yahi123'),
        ]);

        // Sin contraseña falla validación
        $failResponse = $this->post(route('login.quick', $user), []);
        $failResponse->assertSessionHasErrors(['password']);

        // Con contraseña incorrecta
        $wrongResponse = $this->post(route('login.quick', $user), ['password' => 'wrongpass']);
        $wrongResponse->assertSessionHasErrors(['password_'.$user->id]);

        // Con contraseña correcta autentica y redirige
        $response = $this->post(route('login.quick', $user), ['password' => 'yahi123']);
        $response->assertRedirect(route('wishlist.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_can_view_own_wishlist(): void
    {
        $user = User::factory()->create(['name' => 'Miguel']);
        WishlistItem::factory()->create([
            'user_id' => $user->id,
            'title' => 'Cámara Retro',
            'product_url' => 'https://amazon.com/camera',
        ]);

        $response = $this->actingAs($user)->get(route('wishlist.index', ['view' => 'mine']));

        $response->assertOk();
        $response->assertSee('Cámara Retro');
    }

    public function test_user_can_create_a_wishlist_item_and_notify_partner(): void
    {
        $miguel = User::factory()->create(['name' => 'Miguel', 'email' => 'miguel@charmie.app']);
        $yahilin = User::factory()->create(['name' => 'Yahilin', 'email' => 'yahilin@charmie.app']);

        $response = $this->actingAs($yahilin)->post(route('wishlist.store'), [
            'title' => 'Perfume Jazmín',
            'product_url' => 'https://sephora.com/perfume',
            'store_name' => 'Sephora',
            'estimated_price' => 250000,
            'currency' => 'COP',
            'priority' => 'high',
            'notes' => 'Talla 100ml',
        ]);

        $response->assertRedirect(route('wishlist.index', ['view' => 'mine']));
        $this->assertDatabaseHas('wishlist_items', [
            'user_id' => $yahilin->id,
            'title' => 'Perfume Jazmín',
            'priority' => 'high',
        ]);

        // Verificar que Miguel recibió la notificación in-app en base de datos
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $miguel->id,
            'type' => NewWishNotification::class,
        ]);
    }

    public function test_notifications_can_be_marked_as_read(): void
    {
        $miguel = User::factory()->create(['name' => 'Miguel']);
        $yahilin = User::factory()->create(['name' => 'Yahilin']);

        $wish = WishlistItem::factory()->create(['user_id' => $yahilin->id, 'title' => 'Bolso']);
        $miguel->notify(new NewWishNotification($wish, $yahilin));

        $this->assertEquals(1, $miguel->unreadNotifications()->count());

        // Marcar todas como leídas
        $response = $this->actingAs($miguel)->post(route('notifications.readAll'));
        $response->assertSessionHas('info');
        $this->assertEquals(0, $miguel->fresh()->unreadNotifications()->count());
    }

    public function test_anti_spoiler_mode_secret_reservation(): void
    {
        $yahilin = User::factory()->create(['name' => 'Yahilin']);
        $miguel = User::factory()->create(['name' => 'Miguel']);

        $wish = WishlistItem::factory()->create([
            'user_id' => $yahilin->id,
            'title' => 'Bolso Soñado',
            'product_url' => 'https://zara.com/bolso',
            'reserved_by_id' => null,
        ]);

        // Miguel aparta en secreto el deseo de Yahilin
        $response = $this->actingAs($miguel)->post(route('wishlist.reserve', $wish));

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('wishlist_items', [
            'id' => $wish->id,
            'reserved_by_id' => $miguel->id,
        ]);

        // Miguel puede desmarcarlo
        $response = $this->actingAs($miguel)->post(route('wishlist.reserve', $wish));
        $response->assertSessionHas('info');
        $this->assertDatabaseHas('wishlist_items', [
            'id' => $wish->id,
            'reserved_by_id' => null,
        ]);
    }

    public function test_user_cannot_reserve_own_wishlist_item(): void
    {
        $yahilin = User::factory()->create(['name' => 'Yahilin']);
        $wish = WishlistItem::factory()->create([
            'user_id' => $yahilin->id,
            'title' => 'Mi propio deseo',
            'product_url' => 'https://test.com',
        ]);

        $response = $this->actingAs($yahilin)->post(route('wishlist.reserve', $wish));

        $response->assertStatus(403);
    }

    public function test_roulette_page_renders_successfully(): void
    {
        $yahilin = User::factory()->create(['name' => 'Yahilin']);
        $miguel = User::factory()->create(['name' => 'Miguel']);

        WishlistItem::factory()->count(3)->create([
            'user_id' => $yahilin->id,
        ]);

        $response = $this->actingAs($miguel)->get(route('roulette.index'));

        $response->assertOk();
        $response->assertSee('La Ruleta Mágica de Deseos');
    }

    public function test_prevent_back_history_headers_are_applied(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('wishlist.index'));

        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-cache', (string) $response->headers->get('Cache-Control'));
        $response->assertHeader('Pragma', 'no-cache');
    }

    public function test_user_can_update_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password_antiguo'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'password_antiguo',
            'new_password' => 'nuevo_password_123',
            'new_password_confirmation' => 'nuevo_password_123',
        ]);

        $response->assertSessionHas('success');
        $this->assertTrue(Hash::check('nuevo_password_123', $user->fresh()->password));
    }

    public function test_user_can_update_email(): void
    {
        $user = User::factory()->create(['email' => 'viejo@charmie.app']);

        $response = $this->actingAs($user)->put(route('profile.email'), [
            'email' => 'nuevo@gmail.com',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('nuevo@gmail.com', $user->fresh()->email);
    }

    public function test_user_can_update_own_wishlist_item(): void
    {
        $user = User::factory()->create();
        $item = WishlistItem::factory()->create([
            'user_id' => $user->id,
            'title' => 'Título Original',
            'priority' => Priority::Low,
        ]);

        $response = $this->actingAs($user)->put(route('wishlist.update', $item), [
            'title' => 'Título Modificado',
            'product_url' => 'https://tienda.com/producto',
            'priority' => 'high',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('Título Modificado', $item->fresh()->title);
        $this->assertEquals(Priority::High, $item->fresh()->priority);
    }

    public function test_user_cannot_update_partner_wishlist_item(): void
    {
        $miguel = User::factory()->create();
        $yahilin = User::factory()->create();

        $item = WishlistItem::factory()->create([
            'user_id' => $yahilin->id,
            'title' => 'Regalo de Yahilin',
            'priority' => Priority::High,
        ]);

        $response = $this->actingAs($miguel)->put(route('wishlist.update', $item), [
            'title' => 'Intento de hack',
            'product_url' => 'https://hack.com',
            'priority' => 'low',
        ]);

        $response->assertForbidden();
        $this->assertEquals('Regalo de Yahilin', $item->fresh()->title);
    }

    public function test_invalid_priority_fails_validation(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('wishlist.store'), [
            'title' => 'Test Item',
            'product_url' => 'https://test.com',
            'priority' => 'invalid_priority_value',
        ]);

        $response->assertSessionHasErrors(['priority']);
    }
}
