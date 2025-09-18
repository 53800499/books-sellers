@props([
    'order' => null, // Commande à éditer, null si ajout
    'action' => '#', // URL du formulaire
    'show' => 'showAddCommande', // variable AlpineJS
])

<template x-teleport="body">
    <div x-show="show" x-cloak
        class="flex overflow-y-auto fixed inset-0 z-50 justify-center items-center p-4 w-full bg-black/50 no-scrollbar"
        @click.self="show = false">

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-lg p-6 max-w-[700px]">
            <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
                {{ $order ? 'Éditer la commande' : 'Nouvelle commande' }}
            </h2>

            <form method="POST" action="{{ $action }}" class="space-y-4"
                  x-data="{ formErrors: {}, validate() { this.formErrors = {}; const client=(document.querySelector('[name=client]')?.value||'').trim(); const qty=parseInt(document.querySelector('[name=quantity]')?.value||'0',10); if(!client){this.formErrors.client='Le client est requis.';} else if(client.length<2){this.formErrors.client='Min 2 caractères.';} if(!qty||qty<1){this.formErrors.quantity='Quantité minimale 1.';} return Object.keys(this.formErrors).length===0; } }"
                  @submit.prevent="if (validate()) $event.target.submit()">
                @csrf
                @if ($order)
                    @method('PUT')
                @endif

                <!-- Client -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Client</label>
                    <input type="text" name="client" value="{{ $order->client ?? '' }}"
                        :class="['w-full rounded-lg p-2 dark:bg-gray-900 dark:text-white', formErrors.client ? 'border-red-500 dark:border-red-500' : 'border-gray-300 dark:border-gray-700']" required minlength="2" maxlength="100">
                    <p x-show="formErrors.client" x-text="formErrors.client" class="mt-1 text-xs text-red-600"></p>
                </div>

                <!-- Produits -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Produits</label>
                    <textarea name="products"
                        class="p-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        placeholder="Liste des produits et quantités">{{ $order->products ?? '' }}</textarea>
                </div>

                <!-- Quantité totale -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Quantité totale</label>
                    <input type="number" name="quantity" min="1" value="{{ $order->quantity ?? 1 }}"
                        :class="['w-full rounded-lg p-2 dark:bg-gray-900 dark:text-white', formErrors.quantity ? 'border-red-500 dark:border-red-500' : 'border-gray-300 dark:border-gray-700']" required>
                    <p x-show="formErrors.quantity" x-text="formErrors.quantity" class="mt-1 text-xs text-red-600"></p>
                </div>

                <!-- Statut -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Statut</label>
                    <select name="status" class="p-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        <option value="pending" @if(($order->status ?? '') === 'pending') selected @endif>En attente</option>
                        <option value="processing" @if(($order->status ?? '') === 'processing') selected @endif>En traitement</option>
                        <option value="completed" @if(($order->status ?? '') === 'completed') selected @endif>Terminé</option>
                        <option value="cancelled" @if(($order->status ?? '') === 'cancelled') selected @endif>Annulé</option>
                    </select>
                </div>

                <!-- Publier / Activer -->
                <div class="flex gap-2 items-center">
                    <input type="checkbox" name="active" value="1"
                        @if (isset($order) && $order->active) checked @endif
                        class="rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Activer</label>
                </div>

                <!-- Boutons -->
                <div class="flex gap-3 justify-end">
                    <button type="button" @click="{{ $show }} = false"
                        class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:text-gray-300">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 text-white rounded-lg bg-brand-500 hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed" :disabled="!validate()">
                        {{ $order ? 'Mettre à jour' : 'Enregistrer' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
