<!DOCTYPE html>
<html lang="es" class="h-full bg-linear-to-br from-rose-50 via-pink-50 to-amber-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Iniciar Sesión • Charmie Wishlist 🎄</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif-title { font-family: 'Playfair Display', Georgia, serif; }
    </style>
</head>
<body class="min-h-full flex flex-col justify-center py-8 sm:py-12 px-4 sm:px-6 lg:px-8 antialiased">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <!-- Ícono Navideño -->
        <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 rounded-3xl bg-white shadow-xl shadow-rose-100 border border-rose-100 mb-3 transform hover:rotate-6 transition-transform">
            <span class="text-3xl sm:text-4xl">🎄✨</span>
        </div>
        <h1 class="font-serif-title text-2xl sm:text-3xl font-bold tracking-tight text-stone-900">
            Charmie <span class="text-rose-600">Wishlist</span>
        </h1>
        <p class="mt-1 sm:mt-2 text-xs sm:text-sm text-stone-600">
            Nuestra lista mágica de deseos para Navidad
        </p>
    </div>

    <div x-data="{ 
            selectedUser: {{ old('selected_user', $users->first()?->id ?? 'null') }},
            showPass: false
         }" 
         class="mt-6 sm:mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        
        <div class="bg-white/95 backdrop-blur-xl py-6 sm:py-8 px-5 sm:px-10 shadow-2xl shadow-rose-200/50 rounded-3xl border border-rose-100">
            
            <p class="text-xs font-bold uppercase tracking-wider text-rose-500 text-center mb-4">
                Elige tu perfil para ingresar 🎁
            </p>

            <!-- Selector de Perfiles (Yahilin & Miguel) -->
            <div class="grid grid-cols-2 gap-3 sm:gap-4 mb-6">
                @foreach ($users as $u)
                <button type="button" 
                        @click="selectedUser = {{ $u->id }}"
                        :class="selectedUser === {{ $u->id }} 
                            ? 'border-rose-500 ring-2 ring-rose-200 bg-rose-50/70 shadow-md shadow-rose-100' 
                            : 'border-stone-200 bg-white hover:border-rose-300'"
                        class="flex flex-col items-center p-3.5 sm:p-4 rounded-2xl border-2 transition duration-200 cursor-pointer">
                    
                    <!-- Avatar con Inicial -->
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-linear-to-tr {{ $u->name === 'Yahilin' ? 'from-rose-400 to-pink-500' : 'from-amber-400 to-rose-500' }} flex items-center justify-center text-white text-xl sm:text-2xl font-bold shadow-md shadow-rose-200 mb-2">
                        {{ substr($u->name, 0, 1) }}
                    </div>

                    <span class="font-bold text-stone-800 text-sm sm:text-base">
                        {{ $u->name }}
                    </span>
                    <span class="text-[11px] text-stone-400 mt-0.5" 
                          x-text="selectedUser === {{ $u->id }} ? 'Seleccionad@ ✓' : 'Tocar para elegir'"></span>
                </button>
                @endforeach
            </div>

            <!-- Formulario de Contraseña para el Usuario Seleccionado -->
            @foreach ($users as $u)
            <div x-show="selectedUser === {{ $u->id }}" x-cloak class="space-y-4">
                <form action="{{ route('login.quick', $u) }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="selected_user" value="{{ $u->id }}">

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password_{{ $u->id }}" class="block text-xs font-bold text-stone-700 uppercase tracking-wider">
                                Contraseña de {{ $u->name }} *
                            </label>
                            <span class="text-[11px] text-rose-500 font-medium">Requerida</span>
                        </div>

                        <div class="relative">
                            <input :type="showPass ? 'text' : 'password'" 
                                   id="password_{{ $u->id }}" 
                                   name="password" 
                                   required 
                                   autofocus
                                   placeholder="Ingresa tu contraseña"
                                   class="block w-full rounded-xl border border-stone-200 px-3.5 py-3 text-sm focus:border-rose-500 focus:ring-rose-500 focus:outline-hidden pr-10">
                            
                            <button type="button" 
                                    @click="showPass = !showPass" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-stone-400 hover:text-stone-600">
                                <span x-show="!showPass" class="text-xs">👁️</span>
                                <span x-show="showPass" class="text-xs">🙈</span>
                            </button>
                        </div>

                        @error('password_' . $u->id)
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" 
                            class="w-full py-3.5 rounded-xl bg-linear-to-r from-rose-500 to-pink-600 text-white font-bold text-sm shadow-lg shadow-rose-300 hover:from-rose-600 hover:to-pink-700 transition transform active:scale-98">
                        Entrar como {{ $u->name }} ✨
                    </button>
                </form>
            </div>
            @endforeach

            <!-- Separador -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-stone-200"></div>
                </div>
                <div class="relative flex justify-center text-xs uppercase">
                    <span class="bg-white px-3 text-stone-400 font-semibold tracking-wider">o ingresar con correo</span>
                </div>
            </div>

            <!-- Formulario tradicional desplegable -->
            <div x-data="{ showEmailForm: false }">
                <button type="button" @click="showEmailForm = !showEmailForm" 
                        class="w-full text-center text-xs text-stone-500 hover:text-rose-600 font-semibold py-1 transition flex items-center justify-center gap-1">
                    <span x-text="showEmailForm ? 'Ocultar formulario de correo' : 'Ingresar con correo electrónico'"></span>
                    <span x-text="showEmailForm ? '▲' : '▼'"></span>
                </button>

                <form x-show="showEmailForm" x-cloak action="{{ route('login.post') }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-semibold text-stone-700">Correo Electrónico</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required 
                               class="mt-1 block w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm focus:border-rose-500 focus:outline-hidden"
                               placeholder="yahilin@charmie.app">
                        @error('email')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email_password" class="block text-xs font-semibold text-stone-700">Contraseña</label>
                        <input type="password" id="email_password" name="password" required 
                               class="mt-1 block w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm focus:border-rose-500 focus:outline-hidden"
                               placeholder="••••••••">
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-stone-800 py-2.5 text-sm font-bold text-white hover:bg-stone-900 transition">
                        Iniciar Sesión
                    </button>
                </form>
            </div>
        </div>

        <p class="mt-6 text-center text-xs text-stone-400">
            Charmie Wishlist • Uso personal de Yahilin & Miguel ❤️
        </p>
    </div>
</body>
</html>
