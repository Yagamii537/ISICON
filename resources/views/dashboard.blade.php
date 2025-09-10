<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Dashboard
            </h2>

            {{-- Toggle dark mode simple con Alpine --}}
            <button
                x-data
                @click="document.documentElement.classList.toggle('dark');
                        localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light'"
                class="px-3 py-1.5 text-sm rounded-full border border-gray-200 dark:border-gray-700
                       text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800">
                Tema
            </button>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <livewire:dashboard />
        </div>
    </div>

    <script>
        // Mantener preferencia de tema entre cargas
        (function () {
            const saved = localStorage.theme;
            if (saved === 'dark') document.documentElement.classList.add('dark');
        })();
    </script>
</x-app-layout>
