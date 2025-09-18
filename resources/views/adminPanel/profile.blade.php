@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <div x-data="profilePage()">

        <div class="mx-auto max-w-(--breakpoint-2xl) px-5 py-4 md:p-6">
            <x-breadcrumb title="Profil" home-url="{{ url('/') }}" />

            <!-- Carte Profil -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 lg:p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="mb-5 text-lg font-semibold text-gray-800 lg:mb-7 dark:text-white/90">
                    Mon Profil
                </h3>

                {{-- Informations personnelles --}}
                <div class="mb-6 rounded-2xl border border-gray-200 p-5 lg:p-6 dark:border-gray-800">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <h4 class="text-lg font-semibold text-gray-800 lg:mb-6 dark:text-white/90">
                                Informations personnelles
                            </h4>

                            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
                                <div>
                                    <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Prénom</p>
                                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                        {{ auth()->user()->first_name ?? 'ADMIN' }}</p>
                                </div>
                                <div>
                                    <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Nom</p>
                                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                        {{ auth()->user()->last_name ?? 'Non renseigné' }}</p>
                                </div>
                                <div>
                                    <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Adresse e-mail</p>
                                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                        {{ auth()->user()->email ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">Téléphone</p>
                                    <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                                        {{ auth()->user()->phone ?? 'Non renseigné' }}</p>
                                </div>
                            </div>
                        </div>

                        <button @click="isProfileInfoModal = true"
                            class="shadow-theme-xs flex w-full items-center justify-center gap-2 rounded-full border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-800 lg:inline-flex lg:w-auto dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                            <svg class="fill-current" width="18" height="18" viewbox="0 0 18 18" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M15.0911 2.78206C14.2125 1.90338 12.7878 1.90338 11.9092 2.78206L4.57524 10.116C4.26682 10.4244 4.0547 10.8158 3.96468 11.2426L3.31231 14.3352C3.25997 14.5833 3.33653 14.841 3.51583 15.0203C3.69512 15.1996 3.95286 15.2761 4.20096 15.2238L7.29355 14.5714C7.72031 14.4814 8.11172 14.2693 8.42013 13.9609L15.7541 6.62695C16.6327 5.74827 16.6327 4.32365 15.7541 3.44497L15.0911 2.78206ZM12.9698 3.84272C13.2627 3.54982 13.7376 3.54982 14.0305 3.84272L14.6934 4.50563C14.9863 4.79852 14.9863 5.2734 14.6934 5.56629L14.044 6.21573L12.3204 4.49215L12.9698 3.84272ZM11.2597 5.55281L5.6359 11.1766C5.53309 11.2794 5.46238 11.4099 5.43238 11.5522L5.01758 13.5185L6.98394 13.1037C7.1262 13.0737 7.25666 13.003 7.35947 12.9002L12.9833 7.27639L11.2597 5.55281Z"
                                    fill=""></path>
                            </svg>
                            Modifier
                        </button>
                    </div>
                </div>

                {{-- Bloc utilisateur --}}
                <div class="mb-6 rounded-2xl border border-gray-200 p-5 lg:p-6 dark:border-gray-800">
                    <div class="px-2 pr-14">
                        <h4 class="text-lg font-semibold text-gray-800 lg:mb-6 dark:text-white/90">
                            Renforcez la securité de votre espace
                        </h4>
                        <p class="mb-6 text-sm text-gray-500 dark:text-gray-400 lg:mb-7">
                            Mettez à jour votre mot de passe.
                        </p>
                    </div>
                    <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
                        <div class="flex w-full flex-col items-center gap-6 xl:flex-row">
                            <div class="order-3 xl:order-2">
                                <input id="password" name="password" type="password" disabled value="••••••••" only
                                    class="mt-1 w-full rounded-lg border border-blue-300 px-3 py-2 shadow-sm
                          focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                                <label for="password" class="mt-4">Mot de passe</label>
                            </div>
                        </div>
                        <button @click="isPasswordModal = true"
                            class="shadow-theme-xs flex w-full items-center justify-center gap-2 rounded-full border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-800 lg:inline-flex lg:w-auto dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                            <svg class="fill-current" width="18" height="18" viewbox="0 0 18 18" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M15.0911 2.78206C14.2125 1.90338 12.7878 1.90338 11.9092 2.78206L4.57524 10.116C4.26682 10.4244 4.0547 10.8158 3.96468 11.2426L3.31231 14.3352C3.25997 14.5833 3.33653 14.841 3.51583 15.0203C3.69512 15.1996 3.95286 15.2761 4.20096 15.2238L7.29355 14.5714C7.72031 14.4814 8.11172 14.2693 8.42013 13.9609L15.7541 6.62695C16.6327 5.74827 16.6327 4.32365 15.7541 3.44497L15.0911 2.78206ZM12.9698 3.84272C13.2627 3.54982 13.7376 3.54982 14.0305 3.84272L14.6934 4.50563C14.9863 4.79852 14.9863 5.2734 14.6934 5.56629L14.044 6.21573L12.3204 4.49215L12.9698 3.84272ZM11.2597 5.55281L5.6359 11.1766C5.53309 11.2794 5.46238 11.4099 5.43238 11.5522L5.01758 13.5185L6.98394 13.1037C7.1262 13.0737 7.25666 13.003 7.35947 12.9002L12.9833 7.27639L11.2597 5.55281Z"
                                    fill=""></path>
                            </svg>
                            Modifier
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal informations personnelles --}}
        <div x-show="isPasswordModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.away="isPasswordModal = false"
                class="w-full max-w-2xl rounded-2xl bg-white p-6 dark:bg-gray-800">
                <!-- Formulaire complet -->
                <div class="px-2 pr-14">
                    <h4 class="mb-2 text-2xl font-semibold text-gray-800 dark:text-white/90">
                        Modifier les informations personnelles
                    </h4>
                    <p class="mb-6 text-sm text-gray-500 dark:text-gray-400 lg:mb-7">
                        Mettez à jour vos informations pour garder votre profil à jour.
                    </p>
                </div>

                <form method="POST" action="" class="space-y-6">
                    @csrf
                    @method('PUT')


                    {{-- Mots de passe --}}
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="old_password"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ancien mot de
                                passe</label>
                            <input id="old_password" name="old_password" type="password"
                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm
                          focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>

                        <div>
                            <label for="new_password"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nouveau mot de
                                passe</label>
                            <input id="new_password" name="new_password" type="password"
                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm
                          focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>
                    </div>

                    {{-- Boutons --}}
                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button" @click="isProfileInfoModal = false"
                            class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700
                       hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                            Fermer
                        </button>
                        <button type="submit"
                            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white
                       hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Enregistrer
                        </button>
                    </div>
                </form>

            </div>
        </div>
        {{-- Modal informations personnelles --}}
        <div x-show="isProfileInfoModal" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.away="isProfileInfoModal = false"
                class="w-full max-w-2xl rounded-2xl bg-white p-6 dark:bg-gray-800">
                <!-- Formulaire complet -->
                <div class="px-2 pr-14">
                    <h4 class="mb-2 text-2xl font-semibold text-gray-800 dark:text-white/90">
                        Modifier les informations personnelles
                    </h4>
                    <p class="mb-6 text-sm text-gray-500 dark:text-gray-400 lg:mb-7">
                        Mettez à jour vos informations pour garder votre profil à jour.
                    </p>
                </div>

                <form method="POST" action="" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Nom & Prénom --}}
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="first_name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Prénom</label>
                            <input id="first_name" name="first_name" type="text"
                                value="{{ old('first_name', auth()->user()->first_name ?? '') }}"
                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 shadow-sm
                          focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>

                        <div>
                            <label for="last_name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom</label>
                            <input id="last_name" name="last_name" type="text"
                                value="{{ old('last_name', auth()->user()->last_name ?? '') }}"
                                class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 shadow-sm
                          focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                        </div>
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Adresse
                            e-mail</label>
                        <input id="email" name="email" type="email"
                            value="{{ old('email', auth()->user()->email ?? '') }}"
                            class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm
                      focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                    </div>

                    {{-- Téléphone --}}
                    <div>
                        <label for="phone"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Téléphone</label>
                        <input id="phone" name="phone" type="text"
                            value="{{ old('phone', auth()->user()->phone ?? '') }}"
                            class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 shadow-sm
                      focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
                    </div>

                    {{-- Boutons --}}
                    <div class="flex justify-end gap-3 pt-4">
                        <button type="button" @click="isProfileInfoModal = false"
                            class="rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700
                       hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                            Fermer
                        </button>
                        <button type="submit"
                            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white
                       hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Enregistrer
                        </button>
                    </div>
                </form>

            </div>
        </div>


    </div>

    @push('scripts')
        <script>
            function profilePage() {
                return {
                    isPasswordModal: false,
                    isProfileInfoModal: false,
                    isProfileAddressModal: false
                }
            }
        </script>
    @endpush
@endsection
