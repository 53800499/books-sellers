@props([
    'config' => null,
    'action' => '#',
    'show' => 'showAddConfig',
])

<template x-teleport="body">
    <div x-show="{{ $show }}" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 no-scrollbar w-full overflow-y-auto p-4"
        @click.self="{{ $show }} = false">

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-[700px] p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                {{ $config ? 'Éditer la configuration' : 'Ajouter une configuration' }}
            </h2>

            <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-4"
                x-data="{
                    preview: '{{ $config && $config->background_image ? asset('storage/' . $config->background_image) : '' }}',
                    formErrors: {},
                    openFile() { this.$refs.fileInput.click(); },
                    validate(){ this.formErrors={}; const title=(document.querySelector('[name=title]')?.value||'').trim(); if(!title){ this.formErrors.title='Le titre est requis.' } else if(title.length<2){ this.formErrors.title='Min 2 caractères.' } else if(title.length>100){ this.formErrors.title='Max 100 caractères.' } const desc=(document.querySelector('[name=description]')?.value||'').trim(); if(desc.length>1000){ this.formErrors.description='Max 1000 caractères.' } return Object.keys(this.formErrors).length===0; }
                }" @submit.prevent="if (validate()) $event.target.submit()">
                @csrf
                @if ($config)
                    @method('PUT')
                @endif

                <!-- Cadre cliquable 8 cm -->
                <div class="justify-start">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Image d'arrière-plan
                    </label>

                    <div class="w-32 h-32 mx-auto flex items-center justify-center border-2 border-dashed rounded-lg cursor-pointer
                               border-gray-300 dark:border-gray-600 hover:border-brand-500 transition"
                        @click="openFile">
                        <template x-if="!preview">
                            <span class="text-gray-400 dark:text-gray-500 text-xs text-center">
                                Cliquez<br>pour choisir
                            </span>
                        </template>

                        <template x-if="preview">
                            <img :src="preview" alt="Prévisualisation"
                                class="w-full h-full object-cover rounded-lg">
                        </template>
                    </div>

                    <input type="file" name="background_image" x-ref="fileInput" class="hidden" accept="image/*"
                        @change="preview = $event.target.files.length ? URL.createObjectURL($event.target.files[0]) : preview">
                </div>

                <!-- Titre -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Titre</label>
                    <input type="text" name="title" value="{{ $config->title ?? '' }}"
                        :class="['w-full rounded-lg p-2 dark:bg-gray-900 dark:text-white', formErrors.title ? 'border-red-500 dark:border-red-500' : 'border-gray-300 dark:border-gray-700']" required minlength="2" maxlength="100">
                    <p x-show="formErrors.title" x-text="formErrors.title" class="mt-1 text-xs text-red-600"></p>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                    <textarea name="description"
                        :class="['w-full rounded-lg p-2 dark:bg-gray-900 dark:text-white', formErrors.description ? 'border-red-500 dark:border-red-500' : 'border-gray-300 dark:border-gray-700']">{{ $config->description ?? '' }}</textarea>
                    <p x-show="formErrors.description" x-text="formErrors.description" class="mt-1 text-xs text-red-600"></p>
                </div>

                <!-- Boutons -->
                <div class="flex justify-end gap-3">
                    <button type="button" @click="{{ $show }} = false"
                        class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:text-gray-300">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-brand-500 text-white hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed" :disabled="!validate()">
                        {{ $config ? 'Mettre à jour' : 'Enregistrer' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
