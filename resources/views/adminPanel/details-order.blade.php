@extends('layouts.app')

@section('title', 'eCommerce Dashboard')

@section('content')
    <div class="mx-auto max-w-(--breakpoint-2xl) px-5 py-4 md:p-6">
        <x-breadcrumb title="Commandes" home-url="{{ url('/') }}" />

        <!-- Card -->
        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]"
            x-data="bookTable()">
            <!-- Header -->
            <div
                class="flex flex-col justify-between gap-5 border-b border-gray-200 px-5 py-4 sm:flex-row sm:items-center dark:border-gray-800">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Detail de la commande</h3>
                </div>
            </div>
            
        </div>
    </div>

    @push('scripts')
    @endpush
@endsection
