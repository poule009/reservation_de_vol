{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Bienvenue, {{ Auth::user()->name }}</h1>
        <p class="mt-2 text-sm text-gray-300">Gérez vos réservations et découvrez de nouveaux vols</p>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Réservations -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dt class="text-sm font-medium text-gray-500 truncate">Total Réservations</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $stats['total_reservations'] }}</dd>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vols à venir -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dt class="text-sm font-medium text-gray-500 truncate">Vols à venir</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $stats['upcoming_flights'] }}</dd>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vols complétés -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dt class="text-sm font-medium text-gray-500 truncate">Vols complétés</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $stats['completed_flights'] }}</dd>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total dépensé -->
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dt class="text-sm font-medium text-gray-500 truncate">Total dépensé</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_spent'], 0, ',', ' ') }} FCFA</dd>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Prochains vols -->
    @if($upcomingReservations->count() > 0)
    <div class="mb-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-white">Vos prochains vols</h2>
            <a href="{{ route('reservations.index') }}" class="text-indigo-300 hover:text-indigo-100 text-sm font-medium">
                Voir tout →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($upcomingReservations as $reservation)
            <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Confirmée
                        </span>
                        <span class="text-sm text-gray-500">{{ $reservation->booking_reference }}</span>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Vol</p>
                            <p class="text-lg font-semibold">{{ $reservation->flight->flight_number }}</p>
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Départ</p>
                                <p class="font-medium">{{ $reservation->flight->departure_airport }}</p>
                            </div>
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                            <div>
                                <p class="text-sm text-gray-500">Arrivée</p>
                                <p class="font-medium">{{ $reservation->flight->arrival_airport }}</p>
                            </div>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Date de départ</p>
                            <p class="font-medium">{{ $reservation->flight->departure_time->format('d/m/Y à H:i') }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Sièges</p>
                            <p class="font-medium">{{ $reservation->seats->pluck('seat_number')->join(', ') }}</p>
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-3">
                        <a href="{{ route('reservations.show', $reservation) }}"
                            class="flex-1 bg-indigo-600 text-white text-center px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 transition-colors">
                            Détails
                        </a>
                        <a href="{{ route('payments.ticket', $reservation) }}"
                            class="flex-1 border border-indigo-600 text-indigo-600 text-center px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-50 transition-colors">
                            Ticket
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Action rapide -->
    <div class="bg-blue-500 rounded-lg shadow-lg overflow-hidden">
        <div class="px-6 py-12 sm:px-12 sm:py-16 lg:flex lg:items-center lg:justify-between">
            <div>
                <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                    Prêt pour votre prochain voyage ?
                </h2>
                <p class="mt-3 max-w-3xl text-lg text-indigo-200 font-semibold">
                    Découvrez nos vols disponibles et réservez dès maintenant
                </p>
            </div>
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg shadow-lg mt-8 lg:mt-0 lg:flex-shrink-0">
                <a href="{{ route('flights.index') }}"
                    class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-500 hover:bg-gray-900 transition-colors">
                    <svg class="mr-2 -ml-1 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Commencer une réservation
                    <svg class="ml-2 -mr-1 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Diagrammes -->
    <div class="mt-12 mb-8">
        <h2 class="text-2xl font-bold text-white mb-6">Statistiques et analyses</h2>

        <!-- Première ligne : 2 diagrammes -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Graphique des réservations par mois -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Réservations par mois</h3>
                <div class="relative h-80">
                    <canvas id="reservationsChart"></canvas>
                </div>
            </div>

            <!-- Graphique circulaire des statuts -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statuts des réservations</h3>
                <div class="relative h-80 flex items-center justify-center">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Deuxième ligne : graphique pleine largeur -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Dépenses par mois</h3>
            <div class="relative h-80">
                <canvas id="expensesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Troisième ligne : nouveaux diagrammes -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Destinations populaires -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Destinations populaires</h3>
            <div class="relative h-80">
                <canvas id="destinationsChart"></canvas>
            </div>
        </div>

        <!-- Réservations par jour de la semaine -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Réservations par jour</h3>
            <div class="relative h-80">
                <canvas id="dayOfWeekChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Quatrième ligne : nouveaux diagrammes -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Revenus par compagnie aérienne -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Revenus par compagnie</h3>
            <div class="relative h-80">
                <canvas id="airlineRevenueChart"></canvas>
            </div>
        </div>

        <!-- Temps moyen de réservation -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Analyse des réservations</h3>
            <div class="flex items-center justify-center h-80">
                <div class="text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">{{ $chartsData['booking_time_before_departure'] ?? 0 }}</div>
                    <div class="text-lg text-gray-600">Heures moyennes</div>
                    <div class="text-sm text-gray-500 mt-2">avant le départ</div>
                </div>
            </div>
        </div>
    </div>


</div>

<!-- Script Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="application/json" id="chart-data">
    {!! json_encode([
            'reservations_by_month' => array_values($chartsData['reservations_by_month'] ?? array_fill(0, 12, 0)),
            'status_count' => array_values($chartsData['status_count'] ?? ['confirmed' => 0, 'pending' => 0, 'cancelled' => 0]),
            'status_labels' => array_keys($chartsData['status_count'] ?? ['confirmed' => 0, 'pending' => 0, 'cancelled' => 0]),
            'expenses_by_month' => array_values($chartsData['expenses_by_month'] ?? array_fill(0, 12, 0)),
            'popular_destinations' => array_values($chartsData['popular_destinations'] ?? []),
            'popular_destinations_labels' => array_keys($chartsData['popular_destinations'] ?? []),
            'reservations_by_day' => array_values($chartsData['reservations_by_day'] ?? array_fill(0, 7, 0)),
            'revenue_by_airline' => array_values($chartsData['revenue_by_airline'] ?? []),
            'revenue_by_airline_labels' => array_keys($chartsData['revenue_by_airline'] ?? []),
            'booking_time_before_departure' => $chartsData['booking_time_before_departure'] ?? 0
        ]) !!}
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Vérifier si Chart.js est chargé
        if (typeof Chart === 'undefined') {
            console.error('Chart.js n\'est pas chargé. Les diagrammes ne peuvent pas être affichés.');
            return;
        }

        const chartData = JSON.parse(document.getElementById('chart-data').textContent);

        // Utilisation de collect()->values() pour garantir un format array [v1, v2, v3]
        const reservationsData = chartData.reservations_by_month;

        // Pour le statut, on sépare souvent les labels des valeurs
        const statusData = chartData.status_count;
        const statusLabels = chartData.status_labels;
        const expensesData = chartData.expenses_by_month;

        // Nouvelles données pour les diagrammes supplémentaires
        const destinationsData = chartData.popular_destinations;
        const destinationsLabels = chartData.popular_destinations_labels;
        const dayOfWeekData = chartData.reservations_by_day;
        const airlineRevenueData = chartData.revenue_by_airline;
        const airlineRevenueLabels = chartData.revenue_by_airline_labels;

        console.log('Réservations (Array):', reservationsData);
        console.log('Labels Statuts:', statusLabels);
        console.log('Valeurs Statuts:', statusData);

        // Graphique 1 : Réservations par mois (Ligne)
        const reservationsCtx = document.getElementById('reservationsChart');
        if (reservationsCtx) {
            new Chart(reservationsCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
                    datasets: [{
                        label: 'Réservations',
                        data: reservationsData,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: '#05fafa',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                            },
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                            },
                        },
                        x: {
                            grid: {
                                display: false,
                            },
                        },
                    },
                },
            });
            console.log('Graphique réservations créé');
        } else {
            console.log('Élément reservationsChart non trouvé');
        }

        // Graphique 2 : Statuts (Doughnut)
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            // Mapping des statuts anglais vers français pour les étiquettes
            const statusFrenchLabels = statusLabels.map(label => {
                const labelsMap = {
                    'confirmed': 'Confirmée',
                    'pending': 'En attente',
                    'cancelled': 'Annulée'
                };
                return labelsMap[label] || label;
            });

            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: statusFrenchLabels,
                    datasets: [{
                        data: statusData,
                        backgroundColor: [
                            '#10b981',
                            '#1b04eb',
                            '#ef4444',
                        ],
                        borderColor: '#fff',
                        borderWidth: 2,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 15,
                            },
                        },
                    },
                },
            });
            console.log('Graphique statuts créé');
        } else {
            console.log('Élément statusChart non trouvé');
        }

        // Graphique 3 : Dépenses par mois (Barres)
        const expensesCtx = document.getElementById('expensesChart');
        if (expensesCtx) {
            new Chart(expensesCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
                    datasets: [{
                        label: 'Dépenses (FCFA)',
                        data: expensesData,
                        backgroundColor: [
                            '#6366f1',
                            '#8b5cf6',
                            '#a855f7',
                            '#d946ef',
                            '#ec4899',
                            '#f43f5e',
                            '#f97316',
                            '#eab308',
                            '#84cc16',
                            '#22c55e',
                            '#10b981',
                            '#14b8a6',
                        ],
                        borderRadius: 8,
                        borderSkipped: false,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                            },
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString('fr-FR', {
                                        style: 'currency',
                                        currency: 'XOF',
                                        maximumFractionDigits: 0,
                                    });
                                },
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                            },
                        },
                        x: {
                            grid: {
                                display: false,
                            },
                        },
                    },
                }
            });
            console.log('Graphique dépenses créé');
        } else {
            console.log('Élément expensesChart non trouvé');
        }

        // Graphique 4 : Destinations populaires (Barres horizontales)
        const destinationsCtx = document.getElementById('destinationsChart');
        if (destinationsCtx) {
            if (destinationsData.length === 0 || destinationsData.every(val => val === 0)) {
                // Afficher un message si pas de données
                destinationsCtx.parentElement.innerHTML = '<div class="flex items-center justify-center h-80 text-gray-500"><div class="text-center"><div class="text-4xl mb-2">📊</div><div>Aucune donnée disponible</div></div></div>';
            } else {
                new Chart(destinationsCtx, {
                    type: 'bar',
                    data: {
                        labels: destinationsLabels,
                        datasets: [{
                            label: 'Nombre de réservations',
                            data: destinationsData,
                            backgroundColor: [
                                '#3b82f6', '#ef4444', '#10b981', '#f59e0b', '#8b5cf6',
                                '#ec4899', '#06b6d4', '#84cc16', '#f97316', '#6366f1',
                            ],
                            borderRadius: 8,
                            borderSkipped: false,
                        }],
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false,
                            },
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                },
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)',
                                },
                            },
                            y: {
                                grid: {
                                    display: false,
                                },
                            },
                        },
                    },
                });
                console.log('Graphique destinations créé');
            }
        } else {
            console.log('Élément destinationsChart non trouvé');
        }

        // Graphique 5 : Réservations par jour de la semaine (Ligne)
        const dayOfWeekCtx = document.getElementById('dayOfWeekChart');
        if (dayOfWeekCtx) {
            new Chart(dayOfWeekCtx, {
                type: 'line',
                data: {
                    labels: ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'],
                    datasets: [{
                        label: 'Réservations',
                        data: dayOfWeekData,
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#8b5cf6',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                            },
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                            },
                        },
                        x: {
                            grid: {
                                display: false,
                            },
                        },
                    },
                },
            });
            console.log('Graphique jours de la semaine créé');
        } else {
            console.log('Élément dayOfWeekChart non trouvé');
        }

        // Graphique 6 : Revenus par compagnie aérienne (Doughnut)
        const airlineRevenueCtx = document.getElementById('airlineRevenueChart');
        if (airlineRevenueCtx) {
            new Chart(airlineRevenueCtx, {
                type: 'doughnut',
                data: {
                    labels: airlineRevenueLabels,
                    datasets: [{
                        data: airlineRevenueData,
                        backgroundColor: [
                            '#3b82f6', '#ef4444', '#10b981', '#f59e0b', '#8b5cf6',
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 2,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 15,
                            },
                        },
                    },
                },
            });
            console.log('Graphique revenus par compagnie créé');
        } else {
            console.log('Élément airlineRevenueChart non trouvé');
        }
    })
</script>
@endverbatim
@endsection