<x-layouts.app :title="$isPartnerView ? 'Deseos de ' . $targetUser->name : 'Mis Deseos'">
    <div x-data="wishlistManager()" class="space-y-6 sm:space-y-8">
        
        <!-- Header de Sección y Switch de Vistas -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white/80 backdrop-blur-md p-5 sm:p-6 rounded-3xl border border-rose-100 shadow-xs">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-2xl">{{ $isPartnerView ? '💖' : '🎁' }}</span>
                    <h1 class="font-serif-title text-xl sm:text-2xl md:text-3xl font-bold text-stone-900">
                        {{ $isPartnerView ? 'Deseos de ' . $targetUser->name : 'Mis Deseos para Navidad' }}
                    </h1>
                </div>
                <p class="text-xs sm:text-sm text-stone-500 mt-1">
                    @if ($isPartnerView)
                        <span class="inline-flex items-center gap-1 text-rose-600 font-semibold bg-rose-50 px-2.5 py-0.5 rounded-full border border-rose-200">
                            🤫 Modo Secreto:
                        </span>
                        Lo que apartes aquí está oculto para {{ $targetUser->name }} para no arruinar la sorpresa de Nochebuena.
                    @else
                        Agrega todo lo que te gustaría recibir. Tu pareja podrá consultarlo y prepararte sorpresas mágicas.
                    @endif
                </p>
            </div>

            <!-- Botones de Acción (Desktop) -->
            <div class="hidden sm:flex items-center gap-3">
                @if (!$isPartnerView)
                <button @click="openCreateModal()" 
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-linear-to-r from-rose-500 to-pink-600 text-white font-bold text-sm shadow-md shadow-rose-200 hover:from-rose-600 hover:to-pink-700 transition transform hover:-translate-y-0.5 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Nuevo Deseo</span>
                </button>
                @else
                <a href="{{ route('roulette.index') }}" 
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-linear-to-r from-amber-500 to-rose-500 text-white font-bold text-sm shadow-md shadow-amber-200 hover:from-amber-600 hover:to-rose-600 transition transform hover:-translate-y-0.5">
                    <span>🎡 Girar Ruleta</span>
                </a>
                @endif
            </div>
        </div>

        <!-- Barra de Estadísticas Rápidas -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-rose-100 shadow-xs">
                <span class="text-[11px] sm:text-xs text-stone-400 font-medium">Total Deseos</span>
                <p class="text-xl sm:text-2xl font-bold text-stone-900 mt-0.5">{{ $totalItems }}</p>
            </div>
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-rose-100 shadow-xs">
                <span class="text-[11px] sm:text-xs text-stone-400 font-medium">Presupuesto</span>
                <p class="text-xl sm:text-2xl font-bold text-rose-600 mt-0.5 truncate">${{ number_format($totalEstimated, 0, ',', '.') }}</p>
            </div>
            @if ($isPartnerView)
            <div class="bg-emerald-50/80 p-3.5 sm:p-4 rounded-2xl border border-emerald-200 shadow-xs">
                <span class="text-[11px] sm:text-xs text-emerald-700 font-medium">Apartados por ti</span>
                <p class="text-xl sm:text-2xl font-bold text-emerald-800 mt-0.5">{{ $myReservedCount }} 🤫</p>
            </div>
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-rose-100 shadow-xs">
                <span class="text-[11px] sm:text-xs text-stone-400 font-medium">Por comprar</span>
                <p class="text-xl sm:text-2xl font-bold text-amber-600 mt-0.5">{{ max(0, $totalItems - $myReservedCount) }}</p>
            </div>
            @else
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-rose-100 shadow-xs">
                <span class="text-[11px] sm:text-xs text-stone-400 font-medium">Prioridad Alta</span>
                <p class="text-xl sm:text-2xl font-bold text-rose-500 mt-0.5">{{ $items->where('priority', 'high')->count() }}</p>
            </div>
            <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-rose-100 shadow-xs">
                <span class="text-[11px] sm:text-xs text-stone-400 font-medium">Estado</span>
                <p class="text-xs sm:text-sm font-bold text-emerald-600 mt-1 truncate">Visible para {{ $partner?->name ?? 'tu pareja' }} ✨</p>
            </div>
            @endif
        </div>

        <!-- Grid de Deseos -->
        @if ($items->isEmpty())
        <div class="text-center py-12 sm:py-16 bg-white/60 rounded-3xl border border-dashed border-rose-200 p-6 sm:p-8">
            <span class="text-4xl sm:text-5xl">🎁</span>
            <h3 class="font-serif-title text-lg sm:text-xl font-bold text-stone-800 mt-3">Aún no hay deseos en esta lista</h3>
            <p class="text-xs sm:text-sm text-stone-500 mt-1 max-w-md mx-auto">
                @if (!$isPartnerView)
                    Comienza agregando enlaces de tus tiendas favoritas para que {{ $partner?->name ?? 'tu pareja' }} sepa qué te encanta.
                @else
                    {{ $targetUser->name }} aún no ha agregado productos a su lista navideña. ¡Dile que agregue los primeros!
                @endif
            </p>
            @if (!$isPartnerView)
            <button @click="openCreateModal()" class="mt-5 px-6 py-2.5 rounded-full bg-rose-500 text-white font-semibold text-xs sm:text-sm hover:bg-rose-600 transition cursor-pointer">
                + Agregar mi primer deseo
            </button>
            @endif
        </div>
        @else
        <!-- Barra de Búsqueda y Filtros Reactivos -->
        <div class="bg-white/80 backdrop-blur-md p-3.5 sm:p-4 rounded-2xl border border-rose-100 shadow-xs flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400 text-sm">🔍</span>
                <input type="text" x-model="searchQuery" placeholder="Buscar regalo o tienda..." 
                       class="w-full pl-9 pr-8 py-2 rounded-xl border border-stone-200 text-xs sm:text-sm focus:border-rose-500 focus:outline-hidden bg-white/90">
                <button type="button" x-show="searchQuery" @click="searchQuery = ''" class="absolute inset-y-0 right-0 pr-3 flex items-center text-stone-400 hover:text-stone-600 text-xs cursor-pointer">✕</button>
            </div>

            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0 text-xs shrink-0">
                <span class="text-stone-400 text-[11px] font-semibold mr-1">Prioridad:</span>
                <button type="button" @click="filterPriority = 'all'" 
                        :class="filterPriority === 'all' ? 'bg-rose-500 text-white font-bold' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                        class="px-3 py-1.5 rounded-xl transition cursor-pointer">
                    Todas
                </button>
                <button type="button" @click="filterPriority = 'high'" 
                        :class="filterPriority === 'high' ? 'bg-rose-500 text-white font-bold' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                        class="px-2.5 py-1.5 rounded-xl transition cursor-pointer">
                    ❤️❤️❤️ Alta
                </button>
                <button type="button" @click="filterPriority = 'medium'" 
                        :class="filterPriority === 'medium' ? 'bg-amber-400 text-stone-900 font-bold' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                        class="px-2.5 py-1.5 rounded-xl transition cursor-pointer">
                    ⭐⭐ Media
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
            @foreach ($items as $item)
            @php
                $isReservedByMe = $isPartnerView && $item->isReservedBy($currentUser);
            @endphp
            <div x-show="matchesFilter(@js(strtolower($item->title)), @js(strtolower($item->store_name ?? '')), '{{ $item->priority }}')"
                 class="relative bg-white rounded-3xl border overflow-hidden transition-all duration-300 flex flex-col group {{ $isReservedByMe ? 'border-emerald-300 ring-2 ring-emerald-200 shadow-md shadow-emerald-50' : 'border-rose-100/80 hover:shadow-xl hover:shadow-rose-100/50 sm:hover:-translate-y-1' }}">
                
                <!-- Cinta de Estado Secreto (solo visible para quien lo apartó) -->
                @if ($isReservedByMe)
                <div class="bg-linear-to-r from-emerald-600 to-teal-600 text-white text-[11px] sm:text-xs font-bold px-3.5 py-1.5 flex items-center justify-between">
                    <span>🤫 ¡Apartado por ti!</span>
                    <span class="text-emerald-200 text-[10px]">Oculto para {{ $targetUser->name }}</span>
                </div>
                @endif

                <!-- Contenedor de Imagen -->
                <div class="relative h-48 sm:h-56 bg-stone-100 overflow-hidden">
                    @if ($item->image_url)
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center bg-linear-to-br from-rose-50 to-pink-100 text-rose-300">
                            <span class="text-4xl sm:text-5xl">🎁</span>
                            <span class="text-[11px] font-semibold mt-1 text-rose-400">Sin vista previa</span>
                        </div>
                    @endif

                    <!-- Badges Flotantes -->
                    <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5">
                        @if ($item->store_name)
                        <span class="bg-white/95 backdrop-blur-md text-stone-800 text-[11px] font-bold px-2.5 py-1 rounded-full shadow-xs">
                            {{ $item->store_name }}
                        </span>
                        @endif
                    </div>

                    <!-- Badge de Prioridad -->
                    <div class="absolute top-2.5 right-2.5">
                        @if ($item->priority === 'high')
                            <span class="bg-rose-500 text-white text-[11px] font-bold px-2.5 py-1 rounded-full shadow-xs flex items-center gap-1">
                                ❤️❤️❤️ ¡Me encanta!
                            </span>
                        @elseif ($item->priority === 'medium')
                            <span class="bg-amber-400 text-stone-900 text-[11px] font-bold px-2.5 py-1 rounded-full shadow-xs flex items-center gap-1">
                                ⭐⭐ Mucho
                            </span>
                        @else
                            <span class="bg-stone-200 text-stone-700 text-[11px] font-medium px-2.5 py-1 rounded-full shadow-xs">
                                ⭐ Opcional
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Detalles de la Tarjeta -->
                <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-stone-900 text-sm sm:text-base leading-snug line-clamp-2">
                            {{ $item->title }}
                        </h3>

                        <!-- Precio -->
                        @if ($item->estimated_price)
                        <p class="text-base sm:text-lg font-extrabold text-rose-600 mt-1.5">
                            ${{ number_format($item->estimated_price, 0, ',', '.') }} <span class="text-[11px] font-semibold text-stone-400">{{ $item->currency }}</span>
                        </p>
                        @endif

                        <!-- Notas / Talla / Color -->
                        @if ($item->notes)
                        <div class="mt-2.5 p-2.5 sm:p-3 rounded-xl bg-stone-50 border border-stone-100 text-xs text-stone-600">
                            <span class="font-semibold text-stone-800 block mb-0.5">Detalles:</span>
                            {{ $item->notes }}
                        </div>
                        @endif
                    </div>

                    <!-- Acciones Inferiores (Touch-Friendly) -->
                    <div class="mt-4 pt-3 sm:pt-4 border-t border-stone-100 flex items-center justify-between gap-2">
                        <!-- Enlace directo a la tienda -->
                        <a href="{{ $item->product_url }}" target="_blank" rel="noopener noreferrer" 
                           class="inline-flex items-center gap-1 text-xs font-bold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100/80 px-3 py-2.5 rounded-xl transition">
                            <span>Ver producto</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>

                        <!-- Acciones según la vista -->
                        @if ($isPartnerView)
                        <!-- Modo Secreto: Reservar / Liberar -->
                        <form action="{{ route('wishlist.reserve', $item) }}" method="POST">
                            @csrf
                            @if ($isReservedByMe)
                            <button type="submit" class="px-3 py-2.5 rounded-xl text-xs font-semibold bg-stone-100 text-stone-600 hover:bg-stone-200 transition cursor-pointer" title="Liberar">
                                Desmarcar ↩️
                            </button>
                            @else
                            <button type="submit" class="px-3.5 py-2.5 rounded-xl text-xs font-bold bg-linear-to-r from-emerald-500 to-teal-600 text-white shadow-xs hover:from-emerald-600 hover:to-teal-700 transition flex items-center gap-1 cursor-pointer">
                                <span>🎁 Ya lo compré</span>
                            </button>
                            @endif
                        </form>
                        @else
                        <!-- Mis Deseos: Editar / Eliminar -->
                        <div class="flex items-center gap-1">
                            <button @click="openEditModal(@js($item))" 
                                    class="p-2.5 text-stone-400 hover:text-stone-700 hover:bg-stone-100 rounded-xl transition cursor-pointer" title="Editar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </button>
                            <form action="{{ route('wishlist.destroy', $item) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este deseo?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2.5 text-stone-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition cursor-pointer" title="Eliminar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- BOTÓN FLOTANTE MÓVIL PARA AGREGAR DESEO ("FAB") -->
        @if (!$isPartnerView)
        <div class="sm:hidden fixed bottom-20 right-5 z-40">
            <button @click="openCreateModal()" 
                    class="w-14 h-14 rounded-full bg-linear-to-r from-rose-500 to-pink-600 text-white flex items-center justify-center shadow-xl shadow-rose-300 text-2xl font-bold active:scale-95 transition cursor-pointer">
                ＋
            </button>
        </div>
        @endif

        <!-- MODAL: Crear Nuevo Deseo con Scraper Automático (Mobile-Friendly) -->
        <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-stone-900/60 backdrop-blur-xs">
            <div @click.away="showCreateModal = false" class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-rose-100 overflow-hidden max-h-[90vh] flex flex-col">
                <div class="px-5 py-3.5 bg-linear-to-r from-rose-50 to-pink-50 border-b border-rose-100 flex items-center justify-between">
                    <h3 class="font-serif-title text-lg sm:text-xl font-bold text-stone-900 flex items-center gap-1.5">
                        <span>✨</span> Agregar Nuevo Deseo
                    </h3>
                    <button @click="showCreateModal = false" class="text-stone-400 hover:text-stone-600 text-2xl font-bold p-1 cursor-pointer">&times;</button>
                </div>

                <form action="{{ route('wishlist.store') }}" method="POST" class="p-4 sm:p-6 overflow-y-auto space-y-4">
                    @csrf

                    <!-- URL del producto con Autocompletado -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                            Enlace del producto (URL) *
                        </label>
                        <div class="flex gap-2">
                            <input type="url" name="product_url" x-model="form.product_url" required
                                   placeholder="https://www.tienda.com/..." 
                                   class="flex-1 rounded-xl border border-stone-200 px-3 py-2.5 text-xs sm:text-sm focus:border-rose-500 focus:outline-hidden">
                            <button type="button" @click="scrapeUrl()" :disabled="scraping || !form.product_url"
                                    class="px-3 sm:px-4 py-2.5 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-bold transition disabled:opacity-50 flex items-center gap-1 cursor-pointer shrink-0">
                                <span x-show="!scraping">⚡ Autocompletar</span>
                                <span x-show="scraping" class="animate-spin">⏳</span>
                            </button>
                        </div>
                        <p class="text-[10px] sm:text-[11px] text-stone-400 mt-1">Pega el link y pulsa autocompletar para cargar foto, nombre y tienda automáticamente.</p>
                    </div>

                    <!-- Vista previa de imagen si existe -->
                    <template x-if="form.image_url">
                        <div class="relative w-full h-32 sm:h-36 rounded-2xl bg-stone-100 overflow-hidden border border-rose-100 flex items-center justify-center">
                            <img :src="form.image_url" class="w-full h-full object-cover">
                            <button type="button" @click="form.image_url = ''" class="absolute top-2 right-2 bg-stone-900/60 text-white rounded-full p-1 text-xs">✕</button>
                        </div>
                    </template>

                    <!-- Nombre del Producto -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                            Nombre del Regalo / Producto *
                        </label>
                        <input type="text" name="title" x-model="form.title" required 
                               placeholder="Ej: Perfume Floral 50ml, Bolso Beige..." 
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-xs sm:text-sm focus:border-rose-500 focus:outline-hidden">
                    </div>

                    <!-- Tienda y Precio -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                                Tienda
                            </label>
                            <input type="text" name="store_name" x-model="form.store_name" 
                                   placeholder="Zara, Falabella..." 
                                   class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-xs sm:text-sm focus:border-rose-500 focus:outline-hidden">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                                Precio Estimado
                            </label>
                            <div class="flex">
                                <span class="inline-flex items-center px-2.5 rounded-l-xl border border-r-0 border-stone-200 bg-stone-50 text-stone-500 text-xs">$</span>
                                <input type="number" step="0.01" name="estimated_price" x-model="form.estimated_price" 
                                       placeholder="150000" 
                                       class="w-full rounded-r-xl border border-stone-200 px-3 py-2.5 text-xs sm:text-sm focus:border-rose-500 focus:outline-hidden">
                            </div>
                        </div>
                    </div>

                    <!-- Imagen URL (editable) -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                            URL de la Imagen (opcional)
                        </label>
                        <input type="url" name="image_url" x-model="form.image_url" 
                               placeholder="https://..." 
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs sm:text-sm focus:border-rose-500 focus:outline-hidden">
                    </div>

                    <!-- Prioridad Táctil -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                            ¿Cuánto te gustaría tenerlo? *
                        </label>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="flex items-center justify-center p-2 rounded-xl border cursor-pointer transition text-[11px] sm:text-xs font-semibold text-center"
                                   :class="form.priority === 'high' ? 'bg-rose-50 border-rose-500 text-rose-700' : 'border-stone-200 text-stone-600'">
                                <input type="radio" name="priority" value="high" x-model="form.priority" class="sr-only">
                                ❤️❤️❤️ ¡Me encanta!
                            </label>
                            <label class="flex items-center justify-center p-2 rounded-xl border cursor-pointer transition text-[11px] sm:text-xs font-semibold text-center"
                                   :class="form.priority === 'medium' ? 'bg-amber-50 border-amber-500 text-amber-700' : 'border-stone-200 text-stone-600'">
                                <input type="radio" name="priority" value="medium" x-model="form.priority" class="sr-only">
                                ⭐⭐ Mucho
                            </label>
                            <label class="flex items-center justify-center p-2 rounded-xl border cursor-pointer transition text-[11px] sm:text-xs font-semibold text-center"
                                   :class="form.priority === 'low' ? 'bg-stone-100 border-stone-400 text-stone-800' : 'border-stone-200 text-stone-600'">
                                <input type="radio" name="priority" value="low" x-model="form.priority" class="sr-only">
                                ⭐ Por si acaso
                            </label>
                        </div>
                    </div>

                    <!-- Notas / Talla / Especificaciones -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                            Talla, color o notas especiales
                        </label>
                        <textarea name="notes" x-model="form.notes" rows="2" 
                                  placeholder="Ej: Talla M, color crema o negro..." 
                                  class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs sm:text-sm focus:border-rose-500 focus:outline-hidden"></textarea>
                    </div>

                    <div class="pt-3 border-t border-stone-100 flex justify-end gap-2">
                        <button type="button" @click="showCreateModal = false" class="px-4 py-2.5 rounded-xl text-xs font-bold text-stone-500 hover:bg-stone-100 transition cursor-pointer">
                            Cancelar
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-linear-to-r from-rose-500 to-pink-600 text-white text-xs font-bold shadow-md shadow-rose-200 hover:from-rose-600 hover:to-pink-700 transition cursor-pointer">
                            Guardar Deseo 🎁
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL: Editar Deseo Existente -->
        <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-stone-900/60 backdrop-blur-xs">
            <div @click.away="showEditModal = false" class="bg-white w-full max-w-lg rounded-3xl shadow-2xl border border-rose-100 overflow-hidden max-h-[90vh] flex flex-col">
                <div class="px-5 py-3.5 bg-rose-50 border-b border-rose-100 flex items-center justify-between">
                    <h3 class="font-serif-title text-lg sm:text-xl font-bold text-stone-900">Editar Deseo</h3>
                    <button @click="showEditModal = false" class="text-stone-400 hover:text-stone-600 text-2xl font-bold p-1 cursor-pointer">&times;</button>
                </div>

                <form :action="editActionUrl" method="POST" class="p-4 sm:p-6 overflow-y-auto space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Enlace del producto (URL) *</label>
                        <input type="url" name="product_url" x-model="editForm.product_url" required class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs sm:text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Nombre del Regalo *</label>
                        <input type="text" name="title" x-model="editForm.title" required class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs sm:text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Tienda</label>
                            <input type="text" name="store_name" x-model="editForm.store_name" class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Precio Estimado</label>
                            <input type="number" step="0.01" name="estimated_price" x-model="editForm.estimated_price" class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">URL de Imagen</label>
                        <input type="url" name="image_url" x-model="editForm.image_url" class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs sm:text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Prioridad</label>
                        <select name="priority" x-model="editForm.priority" class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs sm:text-sm bg-white">
                            <option value="high">❤️❤️❤️ Alta (¡Me encanta!)</option>
                            <option value="medium">⭐⭐ Media</option>
                            <option value="low">⭐ Baja (Opcional)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Talla o Notas</label>
                        <textarea name="notes" x-model="editForm.notes" rows="2" class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-xs sm:text-sm"></textarea>
                    </div>

                    <div class="pt-3 border-t border-stone-100 flex justify-end gap-2">
                        <button type="button" @click="showEditModal = false" class="px-4 py-2.5 rounded-xl text-xs font-bold text-stone-500 hover:bg-stone-100 transition cursor-pointer">
                            Cancelar
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-500 text-white text-xs font-bold hover:bg-rose-600 transition cursor-pointer">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Script de Alpine.js para interactividad y scraper -->
    <script>
        function wishlistManager() {
            return {
                showCreateModal: false,
                showEditModal: false,
                scraping: false,
                editActionUrl: '',
                searchQuery: '',
                filterPriority: 'all',
                matchesFilter(title, store, priority) {
                    const q = this.searchQuery.toLowerCase().trim();
                    const matchesSearch = !q || title.includes(q) || (store && store.includes(q));
                    const matchesPriority = this.filterPriority === 'all' || this.filterPriority === priority;
                    return matchesSearch && matchesPriority;
                },
                form: {
                    product_url: '',
                    title: '',
                    store_name: '',
                    image_url: '',
                    estimated_price: '',
                    priority: 'high',
                    notes: '',
                },
                editForm: {
                    product_url: '',
                    title: '',
                    store_name: '',
                    image_url: '',
                    estimated_price: '',
                    priority: 'medium',
                    notes: '',
                },
                openCreateModal() {
                    this.form = {
                        product_url: '',
                        title: '',
                        store_name: '',
                        image_url: '',
                        estimated_price: '',
                        priority: 'high',
                        notes: '',
                    };
                    this.showCreateModal = true;
                },
                openEditModal(item) {
                    this.editForm = {
                        product_url: item.product_url || '',
                        title: item.title || '',
                        store_name: item.store_name || '',
                        image_url: item.image_url || '',
                        estimated_price: item.estimated_price || '',
                        priority: item.priority || 'medium',
                        notes: item.notes || '',
                    };
                    this.editActionUrl = '/wishlist/' + item.id;
                    this.showEditModal = true;
                },
                async scrapeUrl() {
                    if (!this.form.product_url) return;
                    this.scraping = true;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const res = await fetch('{{ route('scrape.preview') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ url: this.form.product_url }),
                        });
                        const data = await res.json();
                        if (data.title && !this.form.title) this.form.title = data.title;
                        if (data.image_url) this.form.image_url = data.image_url;
                        if (data.store_name && !this.form.store_name) this.form.store_name = data.store_name;
                        if (data.price && !this.form.estimated_price) this.form.estimated_price = data.price;
                    } catch (e) {
                        console.error('Scraping error:', e);
                    } finally {
                        this.scraping = false;
                    }
                }
            };
        }
    </script>
</x-layouts.app>
