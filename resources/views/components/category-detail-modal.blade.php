@props([
    'show' => 'showDetailModal',
])

<div x-show="{{$show}}" x-cloak
    class="flex overflow-y-auto fixed inset-0 z-50 justify-center items-center p-4 w-full bg-black/50 no-scrollbar"
    @click.self="{{$show}} = false">

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-lg p-6 max-w-[700px]"
         x-transition.opacity x-transition.scale.origin.center>
            <div class="flex gap-4 justify-between items-start">
                <div>
                    <h2 class="mb-1 text-lg font-semibold text-gray-800 dark:text-white">Détails de la catégorie</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Aperçu rapide et lisible</p>
                </div>
                <button type="button" @click="{{$show}} = false" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mt-4 space-y-4">
                <div>
                    <div class="mb-1 text-xs tracking-wide text-gray-500 uppercase dark:text-gray-400">Titre</div>
                    <div class="text-sm text-gray-800 dark:text-gray-100" x-text="selectedCategory.titre || '-' "></div>
                </div>

                <div>
                    <div class="mb-1 text-xs tracking-wide text-gray-500 uppercase dark:text-gray-400">Description</div>
                    <div class="text-sm text-gray-800 whitespace-pre-line dark:text-gray-100" x-text="selectedCategory.description || '-' "></div>
                </div>
            </div>
    </div>
</div>


