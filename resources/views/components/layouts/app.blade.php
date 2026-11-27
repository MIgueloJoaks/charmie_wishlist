<!DOCTYPE html>
<html lang="es" class="h-full bg-rose-50/40">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#fff1f2">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Charmie Wishlist">
    <link rel="manifest" href="/manifest.json">
    
    <title>{{ $title ?? 'Charmie Wishlist' }} • Lista de Deseos Navideña 🎄</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }
        .font-serif-title {
            font-family: 'Playfair Display', Georgia, serif;
        }
        /* Safe area para iPhones con notch / barra inferior */
        .safe-bottom {
            padding-bottom: env(safe-area-inset-bottom, 16px);
        }
    </style>
</head>
<body x-data="{ openProfile: false, profileTab: 'password' }" class="min-h-full flex flex-col antialiased text-stone-800">
    <!-- Barra Superior de Navegación -->
    <header class="sticky top-0 z-40 bg-white/85 backdrop-blur-md border-b border-rose-100 shadow-xs">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 sm:h-16">
                <!-- Logo & Brand -->
                <a href="{{ route('wishlist.index') }}" class="flex items-center gap-2 group">
                    <span class="text-xl sm:text-2xl transform group-hover:scale-110 transition-transform duration-200">🎄</span>
                    <div>
                        <span class="font-serif-title text-lg sm:text-xl font-bold tracking-tight text-rose-600 group-hover:text-rose-700 transition">Charmie</span>
                        <span class="text-[10px] sm:text-xs uppercase tracking-widest text-stone-400 font-semibold ml-1">Wishlist</span>
                    </div>
                </a>

                @auth
                <!-- Navegación Central (Desktop) -->
                <nav class="hidden md:flex items-center gap-1 bg-stone-100/80 p-1 rounded-full border border-stone-200/60">
                    <a href="{{ route('wishlist.index', ['view' => 'mine']) }}" 
                       class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ request('view') !== 'partner' && request()->routeIs('wishlist.*') ? 'bg-white text-rose-600 shadow-xs' : 'text-stone-600 hover:text-stone-900' }}">
                        🎁 Mis Deseos
                    </a>
                    <a href="{{ route('wishlist.index', ['view' => 'partner']) }}" 
                       class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ request('view') === 'partner' ? 'bg-white text-rose-600 shadow-xs' : 'text-stone-600 hover:text-stone-900' }}">
                        💖 Deseos de {{ auth()->user()->partner()?->name ?? 'mi pareja' }}
                    </a>
                    <a href="{{ route('roulette.index') }}" 
                       class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ request()->routeIs('roulette.*') ? 'bg-white text-rose-600 shadow-xs' : 'text-stone-600 hover:text-stone-900' }}">
                        🎡 Ruleta Mágica
                    </a>
                </nav>

                <!-- Acciones de Usuario -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Campanita de Notificaciones In-App -->
                    <div x-data="{ openNotifications: false }" class="relative">
                        @php
                            $unreadCount = auth()->user()->unreadNotifications->count();
                            $recentNotifications = auth()->user()->notifications()->take(6)->get();
                        @endphp
                        <button @click="openNotifications = !openNotifications" 
                                type="button" 
                                class="relative p-1.5 sm:p-2 text-stone-500 hover:text-rose-600 hover:bg-rose-50 rounded-full transition cursor-pointer"
                                title="Novedades navideñas">
                            <span class="text-xl sm:text-2xl">🔔</span>
                            @if ($unreadCount > 0)
                            <span class="absolute top-0.5 right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white shadow-xs animate-pulse">
                                {{ $unreadCount }}
                            </span>
                            @endif
                        </button>

                        <!-- Dropdown de Notificaciones -->
                        <div x-show="openNotifications" 
                             @click.away="openNotifications = false" 
                             x-cloak 
                             class="absolute right-0 mt-2 w-80 sm:w-96 rounded-3xl bg-white/95 backdrop-blur-xl shadow-2xl border border-rose-100 overflow-hidden z-50">
                            
                            <div class="px-4 py-3 bg-linear-to-r from-rose-50 to-pink-50 border-b border-rose-100 flex items-center justify-between">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-base">✨</span>
                                    <h4 class="font-bold text-stone-800 text-xs sm:text-sm">Novedades de Deseos</h4>
                                </div>
                                @if ($unreadCount > 0)
                                <form action="{{ route('notifications.readAll') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-[11px] font-bold text-rose-600 hover:text-rose-700 cursor-pointer">
                                        Marcar leídas ✓
                                    </button>
                                </form>
                                @endif
                            </div>

                            <div class="max-h-72 overflow-y-auto divide-y divide-stone-100">
                                @forelse ($recentNotifications as $n)
                                @php
                                    $data = $n->data;
                                    $isUnread = $n->unread();
                                @endphp
                                <form action="{{ route('notifications.read', $n->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left p-3 sm:p-3.5 hover:bg-rose-50/50 transition flex items-start gap-3 cursor-pointer {{ $isUnread ? 'bg-rose-50/30' : '' }}">
                                        @if (!empty($data['image_url']))
                                            <img src="{{ $data['image_url'] }}" class="w-11 h-11 rounded-xl object-cover shrink-0 border border-rose-100 mt-0.5">
                                        @else
                                            <div class="w-11 h-11 rounded-xl bg-rose-100 text-rose-500 flex items-center justify-center shrink-0 text-lg mt-0.5">
                                                🎁
                                            </div>
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-semibold text-stone-800 line-clamp-2">
                                                {{ $data['message'] ?? 'Tu pareja actualizó su lista de deseos.' }}
                                            </p>
                                            <span class="text-[10px] text-stone-400 mt-1 block">
                                                {{ $n->created_at->diffForHumans() }}
                                                @if ($isUnread)
                                                <span class="text-rose-500 font-bold ml-1">• Nueva</span>
                                                @endif
                                            </span>
                                        </div>
                                    </button>
                                </form>
                                @empty
                                <div class="py-8 text-center text-stone-400 text-xs">
                                    <span class="text-3xl block mb-1">🎄</span>
                                    No tienes novedades por ahora.<br>Cuando tu pareja agregue regalos los verás aquí.
                                </div>
                                @endforelse
                            </div>

                            @if ($recentNotifications->isNotEmpty())
                            <div class="p-2.5 bg-stone-50 border-t border-stone-100 text-center">
                                <a href="{{ route('wishlist.index', ['view' => 'partner']) }}" class="text-xs font-bold text-rose-600 hover:text-rose-700">
                                    Ver toda la lista de {{ auth()->user()->partner()?->name ?? 'mi pareja' }} →
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Chip de Usuario (Abre Mi Perfil) -->
                    <button type="button" @click="openProfile = true" 
                            title="Toca para editar tu perfil o cambiar contraseña" 
                            class="flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm bg-rose-50 hover:bg-rose-100 border border-rose-200 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full transition cursor-pointer">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="font-bold text-rose-950">{{ auth()->user()->name }}</span>
                        <span class="text-[10px] text-rose-400">⚙️</span>
                    </button>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Cerrar sesión" class="p-1.5 sm:p-2 text-stone-400 hover:text-rose-600 hover:bg-rose-50 rounded-full transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Contenido Principal con espacio para bottom nav en móvil -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-8 pb-28 md:pb-8">
        <!-- Notificaciones Flash -->
        @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
             class="mb-4 sm:mb-6 p-3.5 sm:p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2.5">
                <span class="text-lg">✨</span>
                <p class="text-xs sm:text-sm font-medium">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 font-bold text-lg">&times;</button>
        </div>
        @endif

        @if (session('info'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
             class="mb-4 sm:mb-6 p-3.5 sm:p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2.5">
                <span class="text-lg">ℹ️</span>
                <p class="text-xs sm:text-sm font-medium">{{ session('info') }}</p>
            </div>
            <button @click="show = false" class="text-amber-500 hover:text-amber-700 font-bold text-lg">&times;</button>
        </div>
        @endif

        @if ($errors->any())
        <div class="mb-4 sm:mb-6 p-3.5 sm:p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 shadow-xs">
            <p class="font-bold text-xs sm:text-sm mb-1">Por favor verifica los siguientes campos:</p>
            <ul class="list-disc list-inside text-xs space-y-1">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{ $slot }}
    </main>

    @auth
    <!-- BARRA INFERIOR MÓVIL ESTILO APP NATIVA (iOS / Android) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-xl border-t border-rose-100 shadow-2xl safe-bottom">
        <div class="grid grid-cols-3 h-16 items-center px-2">
            <!-- Pestaña 1: Mis Deseos -->
            <a href="{{ route('wishlist.index', ['view' => 'mine']) }}" 
               class="flex flex-col items-center justify-center py-1 transition {{ request('view') !== 'partner' && request()->routeIs('wishlist.*') ? 'text-rose-600 font-bold' : 'text-stone-400 hover:text-stone-600' }}">
                <span class="text-xl">🎁</span>
                <span class="text-[11px] mt-0.5">Mis Deseos</span>
            </a>

            <!-- Pestaña 2: Deseos de Pareja con badge de nuevos regalos -->
            <a href="{{ route('wishlist.index', ['view' => 'partner']) }}" 
               class="relative flex flex-col items-center justify-center py-1 transition {{ request('view') === 'partner' ? 'text-rose-600 font-bold' : 'text-stone-400 hover:text-stone-600' }}">
                <div class="relative">
                    <span class="text-xl">💖</span>
                    @if ($unreadCount > 0)
                    <span class="absolute -top-1 -right-2 flex h-3.5 w-3.5 items-center justify-center rounded-full bg-rose-500 text-[9px] font-bold text-white shadow-xs animate-pulse">
                        {{ $unreadCount }}
                    </span>
                    @endif
                </div>
                <span class="text-[11px] mt-0.5">{{ auth()->user()->partner()?->name ?? 'Pareja' }}</span>
            </a>

            <!-- Pestaña 3: Ruleta Mágica -->
            <a href="{{ route('roulette.index') }}" 
               class="flex flex-col items-center justify-center py-1 transition {{ request()->routeIs('roulette.*') ? 'text-rose-600 font-bold' : 'text-stone-400 hover:text-stone-600' }}">
                <span class="text-xl">🎡</span>
                <span class="text-[11px] mt-0.5">Ruleta</span>
            </a>
        </div>
    </nav>
    @endauth

    <!-- Footer Desktop -->
    <footer class="hidden md:block mt-auto border-t border-rose-100 bg-white/70 py-6 text-center text-xs text-stone-400">
        <p>Charmie Wishlist • Hecho con amor para Navidad 🎄❤️ Yahilin & Miguel</p>
    </footer>

    @auth
    <!-- MODAL MI PERFIL (Cambiar Contraseña y Correo) -->
    <div x-show="openProfile" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-stone-900/60 backdrop-blur-xs">
        <div @click.away="openProfile = false" class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-rose-100 overflow-hidden transform animate-in fade-in zoom-in-95 duration-200">
            <!-- Header Modal -->
            <div class="px-5 py-4 bg-linear-to-r from-rose-50 to-pink-50 border-b border-rose-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-xl">⚙️</span>
                    <div>
                        <h3 class="font-serif-title font-bold text-stone-900 text-base">Mi Perfil • {{ auth()->user()->name }}</h3>
                        <p class="text-[11px] text-stone-500">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <button @click="openProfile = false" class="text-stone-400 hover:text-stone-600 text-2xl font-bold cursor-pointer">&times;</button>
            </div>

            <!-- Selector de Tabs -->
            <div class="flex border-b border-stone-100 bg-stone-50/50 text-xs font-semibold">
                <button type="button" @click="profileTab = 'password'" 
                        :class="profileTab === 'password' ? 'border-b-2 border-rose-500 text-rose-600 bg-white' : 'text-stone-500 hover:text-stone-800'"
                        class="flex-1 py-3 text-center transition cursor-pointer">
                    🔒 Cambiar Contraseña
                </button>
                <button type="button" @click="profileTab = 'email'" 
                        :class="profileTab === 'email' ? 'border-b-2 border-rose-500 text-rose-600 bg-white' : 'text-stone-500 hover:text-stone-800'"
                        class="flex-1 py-3 text-center transition cursor-pointer">
                    ✉️ Cambiar Correo
                </button>
            </div>

            <div class="p-5">
                <!-- Tab Contraseña -->
                <div x-show="profileTab === 'password'" class="space-y-4">
                    <form action="{{ route('profile.password') }}" method="POST" class="space-y-3.5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Contraseña Actual *</label>
                            <input type="password" name="current_password" required placeholder="••••••••" 
                                   class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-xs sm:text-sm focus:border-rose-500 focus:outline-hidden">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Nueva Contraseña * (mínimo 6 caracteres)</label>
                            <input type="password" name="new_password" required placeholder="••••••••" 
                                   class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-xs sm:text-sm focus:border-rose-500 focus:outline-hidden">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Confirmar Nueva Contraseña *</label>
                            <input type="password" name="new_password_confirmation" required placeholder="••••••••" 
                                   class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-xs sm:text-sm focus:border-rose-500 focus:outline-hidden">
                        </div>

                        <div class="pt-2 flex justify-end gap-2">
                            <button type="button" @click="openProfile = false" class="px-4 py-2 rounded-xl text-xs font-semibold text-stone-500 hover:bg-stone-100 transition cursor-pointer">
                                Cancelar
                            </button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-linear-to-r from-rose-500 to-pink-600 text-white font-bold text-xs shadow-md shadow-rose-200 hover:from-rose-600 hover:to-pink-700 transition cursor-pointer">
                                Guardar Contraseña 🔒
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Tab Correo -->
                <div x-show="profileTab === 'email'" class="space-y-4">
                    <form action="{{ route('profile.email') }}" method="POST" class="space-y-3.5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">Tu Correo Electrónico Personal *</label>
                            <input type="email" name="email" value="{{ auth()->user()->email }}" required 
                                   class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-xs sm:text-sm focus:border-rose-500 focus:outline-hidden">
                            <p class="text-[11px] text-stone-400 mt-1">Puedes colocar tu cuenta de Gmail o Hotmail personal.</p>
                        </div>

                        <div class="pt-2 flex justify-end gap-2">
                            <button type="button" @click="openProfile = false" class="px-4 py-2 rounded-xl text-xs font-semibold text-stone-500 hover:bg-stone-100 transition cursor-pointer">
                                Cancelar
                            </button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-linear-to-r from-rose-500 to-pink-600 text-white font-bold text-xs shadow-md shadow-rose-200 hover:from-rose-600 hover:to-pink-700 transition cursor-pointer">
                                Actualizar Correo ✉️
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endauth

    <!-- Script de Control del Botón Atrás (Previene estados obsoletos por BFCache) -->
    <script>
        window.addEventListener('pageshow', function (event) {
            // Si la página se recupera de la memoria interna al pulsar el botón "Atrás", forzar recarga
            if (event.persisted || (window.performance && window.performance.navigation && window.performance.navigation.type === 2)) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
