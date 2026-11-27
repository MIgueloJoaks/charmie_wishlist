<x-layouts.app title="La Ruleta de la Indecisión 🎡">
    <div x-data="rouletteApp(@js($items))" class="max-w-4xl mx-auto space-y-5 sm:space-y-6">
        
        <!-- Header -->
        <div class="text-center space-y-1.5 sm:space-y-2">
            <div class="inline-flex items-center gap-2 bg-amber-100/80 text-amber-900 border border-amber-200/60 px-3.5 py-1 rounded-full text-[11px] sm:text-xs font-bold uppercase tracking-wider">
                <span>🎡 ¿Indeciso sobre qué regalar?</span>
            </div>
            <h1 class="font-serif-title text-2xl sm:text-3xl md:text-4xl font-bold text-stone-900">
                La Ruleta Mágica de Deseos ✨
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 max-w-lg mx-auto px-2">
                Deja que el destino navideño elija el próximo regalo especial para 
                <strong class="text-rose-600">{{ $partner?->name ?? 'tu pareja' }}</strong>.
            </p>
        </div>

        <!-- Filtros Rápidos Responsive -->
        <div class="flex flex-wrap items-center justify-center gap-2.5 bg-white/80 backdrop-blur-md p-3 rounded-2xl border border-rose-100 shadow-xs text-xs">
            <form method="GET" action="{{ route('roulette.index') }}" class="flex flex-wrap items-center justify-center gap-2.5">
                <label class="flex items-center gap-1.5 font-medium text-stone-700 cursor-pointer">
                    <input type="checkbox" name="unreserved" value="1" {{ $onlyUnreserved ? 'checked' : '' }} onchange="this.form.submit()" 
                           class="rounded text-rose-600 focus:ring-rose-500 cursor-pointer">
                    <span>Solo no apartados</span>
                </label>

                <div class="h-3.5 w-px bg-stone-200"></div>

                <div class="flex items-center gap-1.5">
                    <span class="text-stone-500">Prioridad:</span>
                    <select name="priority" onchange="this.form.submit()" class="rounded-xl border border-stone-200 px-2 py-1 text-xs bg-white cursor-pointer">
                        <option value="">Todas</option>
                        <option value="high" {{ $selectedPriority === 'high' ? 'selected' : '' }}>❤️❤️❤️ Alta</option>
                        <option value="medium" {{ $selectedPriority === 'medium' ? 'selected' : '' }}>⭐⭐ Media</option>
                        <option value="low" {{ $selectedPriority === 'low' ? 'selected' : '' }}>⭐ Baja</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- Tablero de la Ruleta -->
        <div class="relative bg-white/90 backdrop-blur-xl p-5 sm:p-8 rounded-3xl border border-rose-100 shadow-xl shadow-rose-100/50 flex flex-col items-center">
            
            <template x-if="items.length < 2">
                <div class="text-center py-10 sm:py-12">
                    <span class="text-4xl sm:text-5xl">🎁</span>
                    <h3 class="font-serif-title text-lg sm:text-xl font-bold text-stone-800 mt-2 sm:mt-3">Se necesitan al menos 2 regalos</h3>
                    <p class="text-xs sm:text-sm text-stone-500 mt-1 max-w-sm px-4">
                        No hay suficientes opciones disponibles con los filtros actuales para hacer girar la ruleta.
                    </p>
                    <a href="{{ route('wishlist.index', ['view' => 'partner']) }}" class="mt-4 inline-block px-5 py-2.5 rounded-full bg-rose-500 text-white font-bold text-xs hover:bg-rose-600 transition">
                        Ver lista de {{ $partner?->name ?? 'mi pareja' }}
                    </a>
                </div>
            </template>

            <template x-if="items.length >= 2">
                <div class="flex flex-col items-center w-full">
                    
                    <!-- Puntero Superior Festivo -->
                    <div class="relative z-20 -mb-4 sm:-mb-5 flex flex-col items-center">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-amber-400 rotate-45 transform shadow-lg border-2 border-white rounded-xs"></div>
                        <span class="text-base sm:text-lg -mt-3.5 sm:-mt-4 z-30 drop-shadow-md">📍</span>
                    </div>

                    <!-- Canvas Container Ajustable para Pantallas Móviles -->
                    <div class="relative w-72 h-72 sm:w-84 sm:h-84 md:w-96 md:h-96 max-w-[85vw] max-h-[85vw] rounded-full p-2 bg-linear-to-tr from-amber-300 via-rose-300 to-amber-200 shadow-2xl flex items-center justify-center">
                        <canvas id="rouletteCanvas" width="500" height="500" class="w-full h-full rounded-full"></canvas>
                        
                        <!-- Centro de la Ruleta -->
                        <div class="absolute w-14 h-14 sm:w-16 sm:h-16 md:w-20 md:h-20 rounded-full bg-white border-4 border-amber-300 shadow-xl flex items-center justify-center pointer-events-none">
                            <span class="text-xl sm:text-2xl md:text-3xl">🎁</span>
                        </div>
                    </div>

                    <!-- Botón de Giro (Grande y Cómodo para el Pulgar) -->
                    <div class="mt-6 sm:mt-8 w-full sm:w-auto px-4 sm:px-0">
                        <button @click="spin()" :disabled="spinning" 
                                class="w-full sm:w-auto px-6 sm:px-8 py-3.5 sm:py-4 rounded-2xl bg-linear-to-r from-rose-500 via-pink-600 to-amber-500 text-white font-bold text-sm sm:text-base shadow-xl shadow-rose-300 hover:from-rose-600 hover:to-amber-600 transition transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2 cursor-pointer">
                            <span x-show="!spinning">✨ ¡Girar Ruleta Navideña! ✨</span>
                            <span x-show="spinning">Girando la magia... 💫</span>
                        </button>
                    </div>

                    <p class="text-[11px] text-stone-400 mt-3 sm:mt-4 text-center">
                        {{ count($items) }} regalos compitiendo en esta tirada. ¡Suerte! 🎄
                    </p>
                </div>
            </template>
        </div>

        <!-- MODAL DEL REGALO GANADOR (Mobile-Friendly) -->
        <div x-show="showWinnerModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-stone-900/60 backdrop-blur-xs">
            <div @click.away="showWinnerModal = false" class="bg-white w-full max-w-sm sm:max-w-md rounded-3xl shadow-2xl border-2 border-rose-200 overflow-hidden transform animate-in fade-in zoom-in-95 duration-200 max-h-[90vh] flex flex-col">
                <!-- Header Ganador -->
                <div class="p-5 sm:p-6 bg-linear-to-r from-rose-500 via-pink-500 to-amber-400 text-white text-center relative overflow-hidden">
                    <span class="text-4xl sm:text-5xl block animate-bounce">🎉🎁</span>
                    <h3 class="font-serif-title text-xl sm:text-2xl font-bold mt-1.5">¡El Destino ha Elegido!</h3>
                    <p class="text-[11px] sm:text-xs text-rose-100">Regalo seleccionado para {{ $partner?->name ?? 'tu pareja' }}</p>
                </div>

                <div class="p-4 sm:p-6 space-y-3 sm:space-y-4 overflow-y-auto">
                    <template x-if="winner && winner.image_url">
                        <div class="w-full h-36 sm:h-44 rounded-2xl bg-stone-100 overflow-hidden border border-rose-100">
                            <img :src="winner.image_url" :alt="winner.title" class="w-full h-full object-cover">
                        </div>
                    </template>

                    <div>
                        <span class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-rose-600" x-text="winner ? winner.store_name : ''"></span>
                        <h4 class="font-bold text-stone-900 text-base sm:text-lg leading-tight mt-0.5" x-text="winner ? winner.title : ''"></h4>
                        <template x-if="winner && winner.estimated_price">
                            <p class="text-lg sm:text-xl font-extrabold text-rose-600 mt-1">
                                $<span x-text="winner.estimated_price"></span> <span class="text-xs font-semibold text-stone-400" x-text="winner.currency"></span>
                            </p>
                        </template>
                        <template x-if="winner && winner.notes">
                            <div class="mt-2 p-2.5 sm:p-3 bg-stone-50 rounded-xl border border-stone-100 text-xs text-stone-600 italic">
                                💬 "<span x-text="winner.notes"></span>"
                            </div>
                        </template>
                    </div>

                    <!-- Acciones del Ganador (Touch Targets) -->
                    <div class="pt-3 border-t border-stone-100 flex flex-col gap-2">
                        <template x-if="winner && !winner.is_reserved">
                            <form :action="'/wishlist/' + winner.id + '/reserve'" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-3 rounded-xl bg-linear-to-r from-emerald-500 to-teal-600 text-white font-bold text-xs sm:text-sm shadow-md hover:from-emerald-600 hover:to-teal-700 transition flex items-center justify-center gap-1.5 cursor-pointer">
                                    <span>🤫 ¡Apartar en secreto ahora!</span>
                                </button>
                            </form>
                        </template>

                        <template x-if="winner && winner.product_url">
                            <a :href="winner.product_url" target="_blank" rel="noopener noreferrer" 
                               class="w-full py-2.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold transition text-center flex items-center justify-center gap-1">
                                <span>Ver en tienda oficial</span>
                                <span>↗</span>
                            </a>
                        </template>

                        <button @click="showWinnerModal = false" class="py-2 text-xs font-bold text-stone-400 hover:text-stone-600 transition cursor-pointer">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Script de Animación Canvas de la Ruleta -->
    <script>
        function rouletteApp(items) {
            return {
                items: items,
                spinning: false,
                currentRotation: 0,
                showWinnerModal: false,
                winner: null,
                colors: [
                    '#f43f5e', '#fb7185', '#e11d48', '#fda4af',
                    '#10b981', '#059669', '#34d399',
                    '#f59e0b', '#d97706', '#fbbf24',
                    '#ec4899', '#db2777'
                ],
                init() {
                    if (this.items.length >= 2) {
                        this.$nextTick(() => {
                            this.drawWheel(0);
                        });
                    }
                },
                drawWheel(rotationAngle) {
                    const canvas = document.getElementById('rouletteCanvas');
                    if (!canvas) return;
                    const ctx = canvas.getContext('2d');
                    const numSegments = this.items.length;
                    const arcSize = (2 * Math.PI) / numSegments;
                    const centerX = canvas.width / 2;
                    const centerY = canvas.height / 2;
                    const radius = canvas.width / 2;

                    ctx.clearRect(0, 0, canvas.width, canvas.height);

                    for (let i = 0; i < numSegments; i++) {
                        const angle = rotationAngle + i * arcSize;
                        ctx.beginPath();
                        ctx.fillStyle = this.colors[i % this.colors.length];
                        ctx.moveTo(centerX, centerY);
                        ctx.arc(centerX, centerY, radius, angle, angle + arcSize);
                        ctx.lineTo(centerX, centerY);
                        ctx.fill();

                        // Borde de gajo
                        ctx.strokeStyle = '#ffffff';
                        ctx.lineWidth = 3;
                        ctx.stroke();

                        // Texto del regalo en el gajo
                        ctx.save();
                        ctx.translate(centerX, centerY);
                        ctx.rotate(angle + arcSize / 2);
                        ctx.textAlign = 'right';
                        ctx.fillStyle = '#ffffff';
                        ctx.font = 'bold 15px "Plus Jakarta Sans", sans-serif';
                        ctx.shadowColor = 'rgba(0,0,0,0.3)';
                        ctx.shadowBlur = 4;

                        // Truncar título según tamaño
                        let label = this.items[i].title;
                        if (label.length > 20) label = label.substring(0, 18) + '...';
                        ctx.fillText(label, radius - 24, 5);
                        ctx.restore();
                    }
                },
                spin() {
                    if (this.spinning || this.items.length < 2) return;
                    this.spinning = true;
                    this.winner = null;

                    // Vibración háptica en celulares soportados
                    if (navigator.vibrate) {
                        try { navigator.vibrate([20, 30, 20]); } catch (e) {}
                    }

                    // Audio tick sintetizado sutil
                    const audioCtx = window.AudioContext ? new AudioContext() : null;
                    const playTick = () => {
                        if (!audioCtx) return;
                        try {
                            const osc = audioCtx.createOscillator();
                            const gain = audioCtx.createGain();
                            osc.type = 'triangle';
                            osc.frequency.setValueAtTime(600, audioCtx.currentTime);
                            gain.gain.setValueAtTime(0.04, audioCtx.currentTime);
                            gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.05);
                            osc.connect(gain);
                            gain.connect(audioCtx.destination);
                            osc.start();
                            osc.stop(audioCtx.currentTime + 0.05);
                        } catch (e) {}
                    };

                    const numSegments = this.items.length;
                    const arcSize = (2 * Math.PI) / numSegments;

                    const winningIndex = Math.floor(Math.random() * numSegments);

                    const targetSegmentCenter = winningIndex * arcSize + arcSize / 2;
                    const baseTargetAngle = (3 * Math.PI / 2) - targetSegmentCenter;

                    const extraSpins = (5 + Math.floor(Math.random() * 4)) * 2 * Math.PI;
                    const finalAngle = this.currentRotation + extraSpins + (baseTargetAngle - (this.currentRotation % (2 * Math.PI)));

                    const duration = 4500;
                    const startTime = performance.now();
                    const startAngle = this.currentRotation;
                    let lastTickAngle = startAngle;

                    const animate = (currentTime) => {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / duration, 1);

                        const easeOut = 1 - Math.pow(1 - progress, 3);
                        const currentAngle = startAngle + (finalAngle - startAngle) * easeOut;

                        this.drawWheel(currentAngle);

                        if (Math.abs(currentAngle - lastTickAngle) > arcSize) {
                            playTick();
                            lastTickAngle = currentAngle;
                        }

                        if (progress < 1) {
                            requestAnimationFrame(animate);
                        } else {
                            this.currentRotation = finalAngle % (2 * Math.PI);
                            this.spinning = false;
                            this.winner = this.items[winningIndex];

                            if (window.confetti) {
                                window.confetti({
                                    particleCount: 100,
                                    spread: 70,
                                    origin: { y: 0.6 }
                                });
                            }

                            if (navigator.vibrate) {
                                try { navigator.vibrate([100, 50, 100]); } catch (e) {}
                            }

                            setTimeout(() => {
                                this.showWinnerModal = true;
                            }, 500);
                        }
                    };

                    requestAnimationFrame(animate);
                }
            };
        }
    </script>
</x-layouts.app>
