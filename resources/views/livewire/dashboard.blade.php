<div class="space-y-6">
    {{-- Métricas rápidas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ($stats as $s)
            <div class="rounded-2xl p-5 shadow-sm border border-gray-100/50 dark:border-gray-800/50
                        bg-white/80 dark:bg-gray-900/60 backdrop-blur">
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $s['label'] }}</p>
                <div class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">
                    {{ number_format($s['value']) }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Top locaciones por cantidad de áreas --}}
        <div class="lg:col-span-2 rounded-2xl p-5 shadow-sm border border-gray-100/50 dark:border-gray-800/50
                    bg-white/80 dark:bg-gray-900/60">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                    Top locaciones por áreas
                </h3>
            </div>

            <ul class="mt-3 divide-y divide-gray-100/70 dark:divide-gray-800/70">
                @forelse ($topLocaciones as $loc)
                    <li class="py-3 flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-900 dark:text-gray-100">
                                {{ $loc->nombre }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                Campo: {{ optional($loc->campo)->nombre ?? '—' }}
                            </p>
                        </div>
                        <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                            {{ $loc->areas_count }} áreas
                        </span>
                    </li>
                @empty
                    <li class="py-6 text-sm text-gray-500 dark:text-gray-400">Sin datos todavía.</li>
                @endforelse
            </ul>
        </div>

        {{-- Áreas recientes --}}
        <div class="rounded-2xl p-5 shadow-sm border border-gray-100/50 dark:border-gray-800/50
                    bg-white/80 dark:bg-gray-900/60">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">Áreas recientes</h3>
            <ul class="mt-3 divide-y divide-gray-100/70 dark:divide-gray-800/70">
                @forelse ($recentAreas as $a)
                    <li class="py-3">
                        <p class="font-medium text-gray-900 dark:text-gray-100">{{ $a->nombre }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ optional($a->locacion)->nombre ?? '—' }}
                            · {{ optional(optional($a->locacion)->campo)->nombre ?? '—' }}
                        </p>
                    </li>
                @empty
                    <li class="py-6 text-sm text-gray-500 dark:text-gray-400">Nada por aquí aún.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
