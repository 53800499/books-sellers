<div x-data="{ showModal: false }">
    <button @click="showModal = true" class="px-3 py-1 bg-red-600 text-white rounded-lg hover:bg-red-700">
        {{ $confirmText }}
    </button>

    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @click.self="showModal = false">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-md p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">{{ $title }}</h2>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">{{ $message }}</p>
            <div class="flex justify-end gap-3">
                <button type="button" @click="showModal = false" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    {{ $cancelText }}
                </button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                        {{ $confirmText }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
