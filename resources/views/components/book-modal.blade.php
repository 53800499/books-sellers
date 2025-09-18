@props([
    'book' => null, // Livre à éditer, null si ajout
    'action' => '#', // URL du formulaire
    'show' => 'showAddBook', // variable AlpineJS
])

<template x-teleport="body">
    <div x-show="{{ $show }}" x-cloak
        class="flex overflow-y-auto fixed inset-0 z-50 justify-center items-center p-4 w-full bg-black/50 no-scrollbar"
        @click.self="{{ $show }} = false">

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-lg p-6 max-w-[700px]">
            <h2 class="mb-8 text-lg font-semibold text-gray-800 dark:text-white"
                x-text="book.id ? 'Éditer le livre' : 'Ajouter un livre'"></h2>

            <form method="POST" action="{{ $action }}" class="space-y-4"
                  x-data="{
                      book: {{ json_encode($book ?? (object)[]) }},
                      formErrors: {},
                      validate() {
                          this.formErrors = {};

                          // Titre
                          const title = (this.book.title || '').trim();
                          if (!title) {
                              this.formErrors.title = 'Le titre est requis.';
                          } else if (title.length < 3) {
                              this.formErrors.title = 'Le titre doit contenir au moins 3 caractères.';
                          } else if (title.length > 255) {
                              this.formErrors.title = 'Le titre ne doit pas dépasser 255 caractères.';
                          }

                          // Sous-titre
                          const subtitle = (this.book.subtitle || '').trim();
                          if (subtitle && subtitle.length > 255) {
                              this.formErrors.subtitle = 'Le sous-titre ne doit pas dépasser 255 caractères.';
                          }

                          // Auteur
                          const author = (this.book.author || '').trim();
                          if (!author) {
                              this.formErrors.author = 'L\'auteur est requis.';
                          } else if (author.length < 3) {
                              this.formErrors.author = 'Le nom de l\'auteur doit contenir au moins 3 caractères.';
                          } else if (author.length > 100) {
                              this.formErrors.author = 'Le nom de l\'auteur ne doit pas dépasser 100 caractères.';
                          }

                          // Description
                          const description = (this.book.description || '').trim();
                          if (!description) {
                              this.formErrors.description = 'La description est requise.';
                          } else if (description.length < 10) {
                              this.formErrors.description = 'La description doit contenir au moins 10 caractères.';
                          } else if (description.length > 2000) {
                              this.formErrors.description = 'La description ne doit pas dépasser 2000 caractères.';
                          }

                          return Object.keys(this.formErrors).length === 0;
                      }
                  }"
                  @submit.prevent="if (validate()) $el.submit()">
                @csrf
                <template x-if="book.id">
                    @method('PUT')
                </template>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Titre -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Titre</label>
                        <input type="text" name="title" x-model="book.title" required minlength="3" maxlength="255"
                               :class="['mt-1 w-full rounded-lg border px-3 py-2', formErrors.title ? 'border-red-500' : 'border-gray-300']">
                        <p x-show="formErrors.title" x-text="formErrors.title" class="mt-1 text-xs text-red-600"></p>
                    </div>

                    <!-- Sous-titre -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sous-titre</label>
                        <input type="text" name="subtitle" x-model="book.subtitle" maxlength="255"
                               :class="['mt-1 w-full rounded-lg border px-3 py-2', formErrors.subtitle ? 'border-red-500' : 'border-gray-300']">
                        <p x-show="formErrors.subtitle" x-text="formErrors.subtitle" class="mt-1 text-xs text-red-600"></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- Auteur -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Auteur</label>
                        <input type="text" name="author" x-model="book.author" required minlength="3" maxlength="100"
                               :class="['mt-1 w-full rounded-lg border px-3 py-2', formErrors.author ? 'border-red-500' : 'border-gray-300']">
                        <p x-show="formErrors.author" x-text="formErrors.author" class="mt-1 text-xs text-red-600"></p>
                    </div>

                    <!-- Éditeur -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Éditeur</label>
                        <input type="text" name="publisher" x-model="book.publisher"
                               :class="['mt-1 w-full rounded-lg border px-3 py-2']">
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                    <textarea name="description" x-model="book.description" required minlength="10" maxlength="2000"
                              :class="['w-full rounded-lg border p-2', formErrors.description ? 'border-red-500' : 'border-gray-300']"></textarea>
                    <p x-show="formErrors.description" x-text="formErrors.description" class="mt-1 text-xs text-red-600"></p>
                </div>

                <!-- Publier -->
                <div class="flex gap-2 items-center">
                    <input type="checkbox" name="publish" value="1" x-model="book.publish"
                           class="rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Publier</label>
                </div>

                <!-- Boutons -->
                <div class="flex gap-3 justify-end">
                    <button type="button" @click="{{ $show }} = false"
                            class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:text-gray-300">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 text-white rounded-lg bg-brand-500 hover:bg-brand-600">
                        <span x-text="book.id ? 'Mettre à jour' : 'Enregistrer'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
