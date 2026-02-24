{{-- resources/views/flights/search-results.blade.php --}}
@extends('layouts.app')

@section('title', 'Résultats de recherche')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Résultats de recherche</h1>
                <p class="mt-2 text-gray-300">{{ $flights->count() }} vol(s) trouvé(s)</p>
            </div>
            <a href="{{ route('flights.index') }}"
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour aux vols
            </a>
        </div>
    </div>

    <!-- Liste des résultats -->
    @if($flights->count() > 0)
    <div class="grid grid-cols-1 gap-6">
        @foreach($flights as $flight)
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100">
            <div class="bg-blue-700 bg-opacity-50 p-4 text-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white bg-opacity-20 rounded-full p-2">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-blue-100 text-sm">{{ $flight->airline }}</p>
                            <p class="text-xl font-bold">{{ $flight->flight_number }}</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                        @if($flight->available_seats > 50) bg-blue-500 text-white
                        @elseif($flight->available_seats > 20) bg-yellow-500 text-white
                        @else bg-red-500 text-white
                        @endif">
                        {{ $flight->available_seats }} places
                    </span>
                </div>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                    <!-- Départ -->
                    <div class="text-center md:text-left">
                        <p class="text-sm text-gray-500 uppercase tracking-wide mb-1">Départ</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $flight->departure_airport }}</p>
                        <p class="text-sm text-gray-500">{{ $flight->departure_time->format('d/m/Y') }}</p>
                        <p class="text-xl font-bold text-blue-600">{{ $flight->departure_time->format('H:i') }}</p>
                    </div>

                    <!-- Durée -->
                    <div class="text-center">
                        <div class="flex items-center justify-center">
                            <div class="h-px bg-gray-300 flex-1"></div>
                            <div class="mx-3 bg-gray-100 rounded-full px-3 py-1">
                                <span class="text-sm font-semibold text-gray-700">
                                    @if($flight->duration)
                                        {{ floor($flight->duration / 60) }}h {{ $flight->duration % 60 }}m
                                    @else
                                        --
                                    @endif
                                </span>
                            </div>
                            <div class="h-px bg-gray-300 flex-1"></div>
                        </div>
                    </div>

                    <!-- Arrivée -->
                    <div class="text-center md:text-right">
                        <p class="text-sm text-gray-500 uppercase tracking-wide mb-1">Arrivée</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $flight->arrival_airport }}</p>
                        <p class="text-sm text-gray-500">{{ $flight->arrival_time->format('d/m/Y') }}</p>
                        <p class="text-xl font-bold text-blue-600">{{ $flight->arrival_time->format('H:i') }}</p>
                    </div>
                </div>

                <!-- Prix et actions -->
                <div class="mt-6 pt-4 border-t border-gray-200 flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Prix par personne</p>
                        <p class="text-3xl font-bold text-gray-900">{{ number_format($flight->price, 0, ',', ' ') }} <span class="text-base text-gray-500">FCFA</span></p>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('flights.show', $flight) }}"
                           class="inline-flex items-center px-5 py-2 border-2 border-gray-300 text-gray-700 bg-white hover:bg-gray-50 rounded-xl font-semibold text-sm transition-all">
                            Voir détails
                        </a>
                        <a href="{{ route('reservations.create', $flight) }}"
                           class="inline-flex items-center px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-semibold text-sm transition-all shadow-lg">
                            Réserver
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white rounded-lg shadow-sm p-12 text-center">
        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Aucun vol trouvé</h3>
        <p class="text-gray-500 mb-6">Aucun vol ne correspond à vos critères de recherche. Essayez avec d'autres paramètres.</p>
        <a href="{{ route('flights.index') }}"
           class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
            Voir tous les vols
        </a>
    </div>
    @endif
</div>
@endsection
