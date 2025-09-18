@props([
    'action' => '#', // URL du formulaire
    'show' => 'showAddMail', // variable AlpineJS
])

<template x-teleport="body">
    <div x-show="{{ $show }}" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 overflow-y-auto p-4"
        @click.self="{{ $show }} = false">

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg w-full max-w-[700px] p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                Nouveau Mail
            </h2>

            <form method="POST" action="{{ $action }}" class="space-y-4"
                  x-data="{ formErrors: {}, getCkValue(){ try { return (window.CKEDITOR && CKEDITOR.instances && CKEDITOR.instances.editor) ? CKEDITOR.instances.editor.getData() : ($refs.editorTa?.value||''); } catch(e){ return ($refs.editorTa?.value||'') } }, validate(){ this.formErrors={}; const objet=(document.querySelector('[name=objet]')?.value||'').trim(); const desc=(this.getCkValue()||'').replace(/<[^>]*>/g,'').trim(); if(!objet){ this.formErrors.objet='L\'objet est requis.' } else if(objet.length<3){ this.formErrors.objet='Min 3 caractères.' } else if(objet.length>150){ this.formErrors.objet='Max 150 caractères.' } if(!desc){ this.formErrors.description='Le contenu est requis.' } else if(desc.length<5){ this.formErrors.description='Min 5 caractères.' } return Object.keys(this.formErrors).length===0; } }"
                  @submit.prevent="if (validate()) $event.target.submit()">
                @csrf

                <!-- Objet -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Objet</label>
                    <input type="text" name="objet"
                        :class="['w-full rounded-lg p-2 dark:bg-gray-900 dark:text-white', formErrors.objet ? 'border-red-500 dark:border-red-500' : 'border-gray-300 dark:border-gray-700']"
                        required minlength="3" maxlength="150">
                    <p x-show="formErrors.objet" x-text="formErrors.objet" class="mt-1 text-xs text-red-600"></p>
                </div>

                <!-- Description avec CKEditor -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contenu</label>
                    <textarea name="description" id="editor" x-ref="editorTa"
                        :class="['w-full rounded-lg p-2 dark:bg-gray-900 dark:text-white', formErrors.description ? 'border-red-500 dark:border-red-500' : 'border-gray-300 dark:border-gray-700']"></textarea>
                    <p x-show="formErrors.description" x-text="formErrors.description" class="mt-1 text-xs text-red-600"></p>
                </div>

                <!-- Boutons -->
                <div class="flex justify-end gap-3">
                    <button type="button" @click="{{ $show }} = false"
                        class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:text-gray-300">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-brand-500 text-white hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed" :disabled="!validate()">
                        Envoyer
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

@push('scripts')
<script src="https://cdn.ckeditor.com/4.20.2/standard/ckeditor.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        if (document.querySelector('#editor')) {
            CKEDITOR.replace('editor');
        }
    });
</script>
@endpush
