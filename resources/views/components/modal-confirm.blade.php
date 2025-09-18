@props([
    'title' => 'Confirmer',
    'message' => 'Êtes-vous sûr ?',
    'confirmText' => 'Confirmer',
    'cancelText' => 'Annuler',
    'action' => '#',
    'trigger' => true,
    'modalKey' => null,
    'refName' => null,
])

@php
    $confirmLabel = $attributes->get('confirm-text', $confirmText);
    $cancelLabel = $attributes->get('cancel-text', $cancelText);
@endphp

<div x-data="{ showModal: false, actionUrl: '{{ $action }}' }"
    x-on:open-confirm.window="actionUrl = $event.detail.action || actionUrl; showModal = true"
    @if($modalKey) x-on:open-confirm-{{$modalKey}}.window="actionUrl = $event.detail.action; showModal = true" @endif
    @if($refName) x-ref="{{$refName}}" @endif>
    @if($trigger)
    <button @click="showModal = true" class="px-3 py-1 text-white bg-red-600 rounded-lg hover:bg-red-700">
        {{ $confirmLabel }}
    </button>
    @endif

    <div x-show="showModal" x-cloak class="flex fixed inset-0 z-50 justify-center items-center bg-black/50" @click.self="showModal = false">
        <div class="p-6 w-full max-w-md bg-white rounded-xl shadow-lg dark:bg-gray-800 focus:outline-none" tabindex="-1">
            <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">{{ $title }}</h2>
            <p class="mb-6 text-sm text-gray-600 dark:text-gray-300">{{ $message }}</p>
            <div class="flex gap-3 justify-end">
                <button type="button" @click="showModal = false" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    {{ $cancelLabel }}
                </button>
                <form method="POST" :action="actionUrl">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-300">
                        {{ $confirmLabel }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
