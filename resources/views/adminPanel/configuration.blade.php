@extends('layouts.app')

@section('title', 'Configuration Dashboard')

@section('content')
    <div class="mx-auto max-w-(--breakpoint-2xl) px-5 py-4 md:p-6">
        <x-breadcrumb title="Configuration" home-url="{{ url('/') }}" />

        <!-- Card -->
        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]"
            x-data="configTable()">
            <!-- Header -->
            <div
                class="flex flex-col justify-between gap-5 border-b border-gray-200 px-5 py-4 sm:flex-row sm:items-center dark:border-gray-800">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Liste des configurations</h3>
                </div>

                <div class="flex gap-3">

                    <button @click.stop="openAdd()"
                        class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 inline-flex items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-medium text-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                            fill="none">
                            <path d="M5 10H15M10 5V15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </svg>
                        Nouvelle configuration
                    </button>
                </div>
            </div>

            <!-- Search & Filter -->
            <div
                class="border-b border-gray-200 px-5 py-4 dark:border-gray-800 flex flex-col sm:flex-row gap-3 sm:justify-between">
                <input type="text" placeholder="Rechercher..." x-model="search"
                    class="dark:bg-dark-900 shadow-theme-xs h-11 w-full sm:w-[300px] rounded-lg border border-gray-300 px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-none focus:border-brand-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">

                <div class="relative" x-data="{ showFilter: false }">
                    <button @click="showFilter = !showFilter" type="button"
                        class="shadow-theme-xs flex h-11 w-full items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium sm:w-auto sm:min-w-[100px] dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">
                        Filtrer
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            viewBox="0 0 20 20">
                            <path
                                d="M14.6537 5.90414C14.6537 4.48433 13.5027 3.33331 12.0829 3.33331C10.6631 3.33331 9.51206 4.48433 9.51204 5.90415M14.6537 5.90414C14.6537 7.32398 13.5027 8.47498 12.0829 8.47498C10.663 8.47498 9.51204 7.32398 9.51204 5.90415M14.6537 5.90414L17.7087 5.90411M9.51204 5.90415L2.29199 5.90411M5.34694 14.0958C5.34694 12.676 6.49794 11.525 7.91777 11.525C9.33761 11.525 10.4886 12.676 10.4886 14.0958M5.34694 14.0958C5.34694 15.5156 6.49794 16.6666 7.91778 16.6666C9.33761 16.6666 10.4886 15.5156 10.4886 14.0958M5.34694 14.0958L2.29199 14.0958M10.4886 14.0958L17.7087 14.0958"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>

                    <div x-show="showFilter" @click.away="showFilter = false"
                        class="absolute right-0 z-10 mt-2 w-56 rounded-lg border border-gray-200 bg-white p-4 shadow-lg dark:border-gray-700 dark:bg-gray-800">
                        <input type="text" placeholder="Nom de la configuration..." x-model="filterName"
                            class="mb-3 h-10 w-full rounded-lg border px-3 text-sm dark:bg-dark-900 dark:border-gray-700 dark:text-white">
                        <input type="text" placeholder="Type..." x-model="filterType"
                            class="mb-3 h-10 w-full rounded-lg border px-3 text-sm dark:bg-dark-900 dark:border-gray-700 dark:text-white">
                        <button @click="applyFilter()"
                            class="bg-brand-500 hover:bg-brand-600 w-full py-2 rounded-lg text-white text-sm">Appliquer</button>
                    </div>
                </div>
            </div>
            @php
                // Données de test
                $configs = [
                    [
                        'id' => 1,
                        'background_image' => 'bg1.jpg',
                        'title' => 'Accueil',
                        'description' => 'Bienvenue sur notre site',
                    ],
                    // ... autres configurations ...
                ];

                $columns = [
                    [
                        'key' => 'background_image',
                        'label' => 'Image d\'arrière-plan',
                        'render' => function ($item) {
                            return '<img src="' .
                                asset('storage/' . $item['background_image']) .
                                '" class="h-12 w-24 object-cover rounded">';
                        },
                    ],
                    ['key' => 'title', 'label' => 'Titre'],
                    ['key' => 'description', 'label' => 'Description'],
                    [
                        'key' => 'actions',
                        'label' => 'Actions',
                        'render' => function ($item, $idx) {
                            $baseBtn = 'p-2 rounded-full shadow-sm transition focus:outline-none focus:ring-2';
                            $itemB64 = base64_encode(json_encode($item));

                            return '
                <div class="flex gap-3 justify-center items-center">
                    <!-- Voir détails (modal) -->
                    <button type="button"
                        @click.stop="openDetails(JSON.parse(atob(\'' .
                                $itemB64 .
                                '\')))"
                        class="' .
                                $baseBtn .
                                ' bg-gray-100 hover:bg-blue-100 text-blue-600 focus:ring-blue-400"
                        title="Voir détails">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>

                    <!-- Modifier -->
        <button type="button"
            @click.stop="openEdit(JSON.parse(atob(\'' .
                                $itemB64 .
                                '\')))"
            class="p-2 text-green-600 bg-gray-100 rounded-full hover:bg-green-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5h2m-1 0v14m9-7H3" />
                </svg>
        </button>

                    <!-- Supprimer -->
                    <button type="button" @click.stop="openDelete(' .
                                $item['id'] .
                                ')"
                        class="' .
                                $baseBtn .
                                ' bg-gray-100 hover:bg-red-100 text-red-600 focus:ring-red-400"
                        title="Supprimer">
                        <!-- trash icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138
                                  21H7.862a2 2 0 01-1.995-1.858L5
                                  7m5 4v6m4-6v6M9 7V4a1 1 0
                                  011-1h4a1 1 0 011 1v3" />
                        </svg>
                    </button>
                </div>';
                        },
                    ],
                ];

            @endphp
            <!-- Table -->
            <x-dynamic-table :columns="$columns" :items="$configs" />

            <!-- Pagination -->
            <div class="flex justify-between items-center border-t border-gray-200 px-5 py-4 dark:border-gray-800">
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Affichage <span class="font-medium" x-text="startItem()"></span> à <span class="font-medium"
                        x-text="endItem()"></span> sur <span class="font-medium" x-text="configurations.length"></span>
                </span>

                <div class="flex gap-2 items-center">
                    <button @click="prevPage()" :disabled="page === 1"
                        class="px-3 py-1 rounded-lg border">Précedent</button>
                    <template x-for="n in totalPages()" :key="n">
                        <button @click="goToPage(n)" :class="{ 'bg-brand-500 text-white': page === n }"
                            class="px-3 py-1 rounded-lg border" x-text="n"></button>
                    </template>
                    <button @click="nextPage()" :disabled="page === totalPages()"
                        class="px-3 py-1 rounded-lg border">Suivant</button>
                </div>
            </div>

            <!-- Modals -->
            <x-config-modal show="showConfigModal" />
            <x-config-detail-modal show="showDetailModal" />
            <x-modal-confirm :trigger="false" :modal-key="'config'" :action="url('configs')" title="Supprimer cette configuration"
                message="Cette action est irréversible. Confirmez la suppression." confirm-text="Supprimer"
                cancel-text="Annuler" />
        </div>
    </div>

    @push('scripts')
        <script>
            function configTable() {
                return {
                    init() {
                        this.$root.page = 'config'
                    },
                    configs: @json($configs),
                    page: 1,
                    perPage: 7,
                    search: '',
                    filterAuthor: '',
                    filterTitle: '',
                    showConfigModal: false,
                    showDetailModal: false,
                    selectedConfig: {},
                    selectedDeleteId: null,
                    baseUrl: '{{ url('configurations') }}',

                    openAdd() {
                        this.selectedConfig = {};
                        this.showConfigModal = true
                    },
                    openEdit(obj) {
                        this.selectedConfig = typeof obj === 'string' ? JSON.parse(obj) : obj;
                        this.showConfigModal = true
                    },
                    openDetails(obj) {
                        this.selectedConfig = typeof obj === 'string' ? JSON.parse(obj) : obj;
                        this.showDetailModal = true
                    },

                    openDelete(id) {
                        this.selectedDeleteId = id;
                        const action = this.baseUrl + '/' + id;
                        window.dispatchEvent(new CustomEvent('open-confirm-config', {
                            detail: {
                                action
                            }
                        }));
                        window.dispatchEvent(new CustomEvent('open-confirm', {
                            detail: {
                                action
                            }
                        }));
                    },

                    getActionUrl() {
                        return this.selectedConfig.id ? this.baseUrl + '/' + this.selectedConfig.id : this.baseUrl;
                    },

                    submitForm(form) {
                        form.submit();
                        this.showConfigModal = false;
                        this.selectedConfig = {}
                    },

                    // pagination et filtre (inchangés) ...
                }
            }
        </script>
    @endpush
@endsection
