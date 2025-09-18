@props([
    'show' => 'showDetailModal',
])

<div x-show="{{ $show }}" x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 no-scrollbar w-full overflow-y-auto p-4"
    @click.self="{{ $show }} = false">

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-lg p-6 max-w-[700px]"
         x-transition.opacity x-transition.scale.origin.center>
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">Détails de la configuration</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">Aperçu rapide et lisible</p>
            </div>
            <button type="button" @click="{{ $show }} = false"
                class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="mt-4 space-y-4">
            <div>
                <div class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400 mb-1">Image d’arrière-plan</div>
                <div class="flex items-center gap-3">
                    <img :src="'/storage/' + selectedConfig.background_image"
                         alt="Image"
                         class="h-20 w-32 object-cover rounded-lg border border-gray-200 dark:border-gray-700">
                </div>
            </div>

            <div>
                <div class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400 mb-1">Titre</div>
                <div class="text-sm text-gray-800 dark:text-gray-100" x-text="selectedConfig.title || '-' "></div>
            </div>

            <div>
                <div class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400 mb-1">Description</div>
                <div class="text-sm text-gray-800 dark:text-gray-100 whitespace-pre-line" x-text="selectedConfig.description || '-' "></div>
            </div>
        </div>
    </div>
</div>
