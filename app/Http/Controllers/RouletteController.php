<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WishlistItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RouletteController extends Controller
{
    /**
     * Display the Decision Roulette for picking a gift for your partner.
     */
    public function index(Request $request): View
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        $partner = $currentUser->partner();

        // Por defecto, carga los items de la pareja
        $itemsQuery = WishlistItem::query();

        if ($partner !== null) {
            $itemsQuery->where('user_id', $partner->id);
        } else {
            // Si por alguna razón no hay pareja aún, usa los propios
            $itemsQuery->where('user_id', $currentUser->id);
        }

        // Filtro opcional: solo no reservados o todos
        $onlyUnreserved = $request->boolean('unreserved', true);
        if ($onlyUnreserved) {
            $itemsQuery->whereNull('reserved_by_id');
        }

        // Filtro por prioridad si se especifica
        if ($request->filled('priority')) {
            $itemsQuery->where('priority', $request->string('priority'));
        }

        $items = $itemsQuery->get()->map(function (WishlistItem $item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'store_name' => $item->store_name ?? 'Tienda',
                'product_url' => $item->product_url,
                'image_url' => $item->image_url,
                'estimated_price' => $item->estimated_price ? number_format($item->estimated_price, 0, ',', '.') : null,
                'currency' => $item->currency,
                'priority' => $item->priority->value,
                'notes' => $item->notes,
                'is_reserved' => $item->isReserved(),
            ];
        });

        return view('roulette.index', [
            'currentUser' => $currentUser,
            'partner' => $partner,
            'items' => $items,
            'onlyUnreserved' => $onlyUnreserved,
            'selectedPriority' => $request->query('priority', ''),
        ]);
    }
}
