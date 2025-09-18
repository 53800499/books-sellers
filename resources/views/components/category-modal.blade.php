@props([
    'show' => 'showAddCategory', // variable AlpineJS
])

<template x-teleport="body">
    <div x-show="{{$show}}" x-cloak
        class="flex overflow-y-auto fixed inset-0 z-50 justify-center items-center p-4 w-full bg-black/50 no-scrollbar"
        @click.self="{{$show}} = false">

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-lg p-6 max-w-[700px]">
            <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white"
                x-text="selectedCategory.id ? 'Éditer la catégorie' : 'Ajouter une catégorie'"></h2>

            <form method="POST" :action="getActionUrl()" class="space-y-4"
                  x-data="{
                      formErrors: {},
                      validate() {
                          this.formErrors = {};
                          const title = (selectedCategory.titre || '').trim();
                          const description = (selectedCategory.description || '').trim();
                          if (!title) {
                              this.formErrors.titre = 'Le titre est requis.';
                          } else if (title.length < 2) {
                              this.formErrors.titre = 'Le titre doit contenir au moins 2 caractères.';
                          } else if (title.length > 100) {
                              this.formErrors.titre = 'Le titre ne doit pas dépasser 100 caractères.';
                          }
                          if (description && description.length > 500) {
                              this.formErrors.description = 'La description ne doit pas dépasser 500 caractères.';
                          }
                          return Object.keys(this.formErrors).length === 0;
                      },
                  }"
                  @submit.prevent="if (validate()) submitForm($event.target)">
                @csrf
                <template x-if="selectedCategory.id">
                    @method('PUT')
                </template>

                <!-- Titre -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Titre</label>
                    <input type="text" name="titre" x-model="selectedCategory.titre" minlength="2" maxlength="100"
                        :class="['w-full rounded-lg p-2 dark:bg-gray-900 dark:text-white', formErrors.titre ? 'border-red-500 dark:border-red-500' : 'border-gray-300 dark:border-gray-700']"
                        required aria-invalid="true" :aria-invalid="!!formErrors.titre">
                    <p x-show="formErrors.titre" x-text="formErrors.titre" class="mt-1 text-xs text-red-600"></p>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                    <textarea name="description" x-model="selectedCategory.description" maxlength="500"
                        :class="['w-full rounded-lg p-2 dark:bg-gray-900 dark:text-white', formErrors.description ? 'border-red-500 dark:border-red-500' : 'border-gray-300 dark:border-gray-700']"></textarea>
                    <div class="flex justify-between mt-1 text-xs">
                        <p x-show="formErrors.description" x-text="formErrors.description" class="text-red-600"></p>
                        <span class="text-gray-400" x-text="(selectedCategory.description || '').length + '/500'"></span>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="flex gap-3 justify-end">
                    <button type="button" @click="{{$show}} = false"
                        class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:text-gray-300">
                        Annuler
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-white rounded-lg bg-brand-500 hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="!validate()"
                        x-text="selectedCategory.id ? 'Mettre à jour' : 'Enregistrer'"></button>
                </div>
            </form>
        </div>
    </div>
</template>
