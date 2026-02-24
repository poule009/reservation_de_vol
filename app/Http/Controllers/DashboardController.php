<?php

namespace App\Http\Controllers;
// app/Http/Controllers/DashboardController



use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {

        /** @var User $user */
        $user = Auth::user();

        // Charger les réservations avec leurs relations
        $reservations = $user->reservations()
            ->with(['flight', 'seats', 'payment'])
            ->latest()
            ->paginate(10);

        // Statistiques de l'utilisateur
        $stats = [
            'total_reservations' => $user->totalReservations(),
            'completed_flights' => $user->completedFlights(),
            'total_spent' => $user->totalSpent(),
            'upcoming_flights' => $user->reservations()
                ->whereHas('flight', function ($query) {
                    $query->where('departure_time', '>', now());
                })
                ->where('status', 'confirmed')
                ->count(),
        ];

        // Prochains vols (tri par date de départ via jointure)
        $upcomingReservations = $user->reservations()
            ->whereHas('flight', function ($query) {
                $query->where('departure_time', '>', now());
            })
            ->where('reservations.status', 'confirmed')
            ->with(['flight', 'seats'])
            ->join('flights', 'reservations.flight_id', '=', 'flights.id')
            ->orderBy('flights.departure_time', 'asc')
            ->select('reservations.*')
            ->limit(3)
            ->get();

        // Données pour les diagrammes
        $chartsData = [
            'reservations_by_month' => $this->getReservationsByMonth($user),
            'status_count' => $this->getStatusCount($user),
            'expenses_by_month' => $this->getExpensesByMonth($user),
            'popular_destinations' => $this->getPopularDestinations($user),
            'reservations_by_day' => $this->getReservationsByDayOfWeek($user),
            'revenue_by_airline' => $this->getRevenueByAirline($user),
            'booking_time_before_departure' => $this->getAverageBookingTime($user),
        ];

        return view('dashboard', compact('reservations', 'stats', 'upcomingReservations', 'chartsData'));
    }

    /**
     * Obtenir les réservations par mois
     */
    private function getReservationsByMonth(User $user)
    {
        $data = $user->reservations()
            ->selectRaw("MONTH(created_at) as month, COUNT(*) as count")
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw("MONTH(created_at)"))
            ->pluck('count', 'month')
            ->toArray();

        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = $data[$i] ?? 0;
        }

        return $months;
    }

    /**
     * Obtenir le compte des statuts
     */
    private function getStatusCount(User $user)
    {
        return [
            'confirmed' => $user->reservations()->where('status', 'confirmed')->count(),
            'pending' => $user->reservations()->where('status', 'pending')->count(),
            'cancelled' => $user->reservations()->where('status', 'cancelled')->count(),
        ];
    }

    /**
     * Obtenir les dépenses par mois
     */
    private function getExpensesByMonth(User $user)
    {
        $data = $user->reservations()
            ->selectRaw("MONTH(created_at) as month, SUM(total_amount) as total")
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw("MONTH(created_at)"))
            ->pluck('total', 'month')
            ->toArray();

        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = (int)($data[$i] ?? 0);
        }

        return $months;
    }

    /**
     * Obtenir les destinations populaires
     */
    private function getPopularDestinations(User $user)
    {
        return $user->reservations()
            ->join('flights', 'reservations.flight_id', '=', 'flights.id')
            ->selectRaw("CONCAT(COALESCE(flights.arrival_city, 'Ville inconnue'), ' (', flights.arrival_airport, ')') as destination, COUNT(*) as count")
            ->whereYear('reservations.created_at', now()->year)
            ->groupBy('flights.arrival_city', 'flights.arrival_airport')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->pluck('count', 'destination')
            ->toArray();
    }

    /**
     * Obtenir les réservations par jour de la semaine
     */
    private function getReservationsByDayOfWeek(User $user)
    {
        $data = $user->reservations()
            ->selectRaw("DAYOFWEEK(created_at) as day, COUNT(*) as count")
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw("DAYOFWEEK(created_at)"))
            ->pluck('count', 'day')
            ->toArray();

        $days = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
        $result = [];
        for ($i = 1; $i <= 7; $i++) {
            $result[] = $data[$i] ?? 0;
        }

        return $result;
    }

    /**
     * Obtenir les revenus par compagnie aérienne
     */
    private function getRevenueByAirline(User $user)
    {
        return $user->reservations()
            ->join('flights', 'reservations.flight_id', '=', 'flights.id')
            ->selectRaw("flights.airline, SUM(reservations.total_amount) as revenue")
            ->whereYear('reservations.created_at', now()->year)
            ->groupBy('flights.airline')
            ->orderBy('revenue', 'desc')
            ->limit(5)
            ->pluck('revenue', 'airline')
            ->toArray();
    }

    /**
     * Obtenir le temps moyen de réservation avant le départ
     */
    private function getAverageBookingTime(User $user)
    {
        $data = $user->reservations()
            ->join('flights', 'reservations.flight_id', '=', 'flights.id')
            ->selectRaw("AVG(TIMESTAMPDIFF(HOUR, reservations.created_at, flights.departure_time)) as avg_hours")
            ->whereYear('reservations.created_at', now()->year)
            ->where('flights.departure_time', '>', 'reservations.created_at')
            ->first();

        return round($data->avg_hours ?? 0, 1);
    }
}
