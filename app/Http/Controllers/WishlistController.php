<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WishlistItem;
use App\Notifications\NewWishNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /**
     * Display the wishlist (either my own list or my partner's list).
     */
    public function index(Request $request): View
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        $partner = $currentUser->partner();
        $view = $request->query('view', 'mine');

        if ($view === 'partner' && $partner !== null) {
            $items = $partner->wishlistItems()->latest()->get();
            $targetUser = $partner;
            $isPartnerView = true;

            // Marcar notificaciones como leídas al ver la lista de la pareja
            $currentUser->unreadNotifications->markAsRead();
        } else {
            $items = $currentUser->wishlistItems()->latest()->get();
            $targetUser = $currentUser;
            $isPartnerView = false;
        }

        // Estadísticas
        $totalItems = $items->count();
        $totalEstimated = $items->sum('estimated_price');
        $myReservedCount = $isPartnerView
            ? $items->where('reserved_by_id', $currentUser->id)->count()
            : 0;

        return view('wishlist.index', [
            'currentUser' => $currentUser,
            'partner' => $partner,
            'targetUser' => $targetUser,
            'items' => $items,
            'isPartnerView' => $isPartnerView,
            'totalItems' => $totalItems,
            'totalEstimated' => $totalEstimated,
            'myReservedCount' => $myReservedCount,
        ]);
    }

    /**
     * Store a new wishlist item for the logged in user.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'product_url' => ['required', 'url', 'max:2000'],
            'store_name' => ['nullable', 'string', 'max:100'],
            'image_url' => ['nullable', 'url', 'max:2000'],
            'estimated_price' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:10'],
            'priority' => ['required', 'in:high,medium,low'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $item = $currentUser->wishlistItems()->create([
            'title' => $validated['title'],
            'product_url' => $validated['product_url'],
            'store_name' => $validated['store_name'] ?? null,
            'image_url' => $validated['image_url'] ?? null,
            'estimated_price' => $validated['estimated_price'] ?? null,
            'currency' => $validated['currency'] ?? 'COP',
            'priority' => $validated['priority'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Notificar in-app a la pareja
        $partner = $currentUser->partner();
        if ($partner !== null) {
            $partner->notify(new NewWishNotification($item, $currentUser));
        }

        return redirect()->route('wishlist.index', ['view' => 'mine'])
            ->with('success', '¡Deseo agregado a tu lista con éxito! 🎁✨');
    }

    /**
     * Update an existing wishlist item.
     */
    public function update(Request $request, WishlistItem $item): RedirectResponse
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        if ($item->user_id !== $currentUser->id) {
            abort(403, 'No tienes permiso para modificar este regalo.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'product_url' => ['required', 'url', 'max:2000'],
            'store_name' => ['nullable', 'string', 'max:100'],
            'image_url' => ['nullable', 'url', 'max:2000'],
            'estimated_price' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:10'],
            'priority' => ['required', 'in:high,medium,low'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $item->update($validated);

        return back()->with('success', '¡Deseo actualizado correctamente! ✨');
    }

    /**
     * Remove the specified wishlist item.
     */
    public function destroy(WishlistItem $item): RedirectResponse
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        if ($item->user_id !== $currentUser->id) {
            abort(403, 'No tienes permiso para eliminar este regalo.');
        }

        $item->delete();

        return back()->with('success', 'Deseo eliminado de tu lista.');
    }

    /**
     * Secretly reserve or unreserve a partner's item (Anti-Spoilers!).
     */
    public function toggleReserve(WishlistItem $item): RedirectResponse
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        if ($item->user_id === $currentUser->id) {
            abort(403, 'No puedes reservar tus propios regalos.');
        }

        if ($item->reserved_by_id === $currentUser->id) {
            // Cancelar reserva
            $item->update([
                'reserved_by_id' => null,
                'reserved_at' => null,
            ]);

            return back()->with('info', 'Has liberado este regalo. Vuelve a estar pendiente 🎁');
        }

        // Marcar como reservado por mí
        $item->update([
            'reserved_by_id' => $currentUser->id,
            'reserved_at' => now(),
        ]);

        return back()->with('success', '🤫 ¡Regalo marcado en secreto como comprado/apartado por ti!');
    }
}
