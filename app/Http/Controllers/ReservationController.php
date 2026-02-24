<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateReservationRequest;
use App\Models\Flight;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\StoreReservationRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ReservationController extends Controller
{
    use AuthorizesRequests;

    /**
     * Liste des réservations de l'utilisateur
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $reservations = $user->reservations()
            ->with(['flight', 'seats', 'payment'])
            ->latest()
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    /**
     * Formulaire de création de réservation
     */
    public function create(Flight $flight)
    {
        if (!$flight->isAvailable()) {
            return redirect()->route('flights.index')
                ->with('error', 'Ce vol n\'est plus disponible');
        }

        return view('reservations.create', compact('flight'));
    }

    /**
     * Enregistrer une réservation
     */
    public function store(StoreReservationRequest $request, Flight $flight)
    {
        // Vérifier la disponibilité du vol
        if (!$flight->isAvailable()) {
            return redirect()->route('flights.index')
                ->with('error', 'Ce vol n\'est plus disponible');
        }

        // Vérifier que le vol n'est pas déjà parti
        if (!$flight->departure_time->isFuture()) {
            return redirect()->route('flights.index')
                ->with('error', 'Ce vol a déjà décollé');
        }

        // Vérifier la disponibilité des sièges (au moins 1 siège disponible)
        if ($flight->available_seats < 1) {
            return redirect()->route('flights.index')
                ->with('error', 'Aucun siège disponible pour ce vol');
        }

        try {
            $reservation = DB::transaction(function () use ($request, $flight) {
                return Reservation::create([
                    'user_id' => Auth::id(),
                    'flight_id' => $flight->id,
                    'booking_reference' => Reservation::generateBookingReference(),
                    'passenger_first_name' => $request->passenger_first_name,
                    'passenger_last_name' => $request->passenger_last_name,
                    'passenger_phone' => $request->passenger_phone,
                    'passenger_email' => $request->passenger_email,
                    'status' => 'pending',
                    'total_amount' => $flight->price,
                    'booking_date' => now(),
                ]);
            });

            return redirect()->route('seats.select', $reservation)
                ->with('success', 'Informations enregistrées. Veuillez choisir vos sièges.');

        } catch (\Exception $e) {
            // Log l'erreur pour le débogage
            Log::error('Erreur lors de la création de réservation', [
                'user_id' => Auth::id(),
                'flight_id' => $flight->id,
                'error' => $e->getMessage()
            ]);

            return back()->withInput()
                ->with('error', 'Une erreur est survenue lors de la réservation. Veuillez réessayer.');
        }
    }

    /**
     * Afficher les détails d'une réservation
     */
    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        $reservation->load(['flight', 'seats', 'payment']);

        return view('reservations.show', compact('reservation'));
    }

    /**
     * Formulaire de modification
     */
    public function edit(Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        return view('reservations.edit', compact('reservation'));
    }

    /**
     * Mettre à jour une réservation
     */
    public function update(UpdateReservationRequest $request, Reservation $reservation)
    {
        $reservation->update($request->only([
            'passenger_first_name',
            'passenger_last_name',
            'passenger_phone',
            'passenger_email',
        ]));

        return redirect()->route('reservations.show', $reservation)
            ->with('success', 'Réservation mise à jour avec succès');
    }

    /**
     * Annuler une réservation
     */
    public function destroy(Reservation $reservation)
    {
        $this->authorize('delete', $reservation);

        // Charger les relations nécessaires
        $reservation->load(['flight', 'seats', 'payment']);

        DB::transaction(function () use ($reservation) {
            // Utiliser la méthode centralisée du modèle pour éviter la duplication
            $reservation->cancel();

            // Si paiement effectué, initier le remboursement
            // Note: Le vrai remboursement devrait être géré par un service de paiement
            if ($reservation->payment && $reservation->payment->isCompleted()) {
                $reservation->payment->update(['status' => 'refunded']);
                // TODO: Intégrer un vrai service de remboursement (Stripe, PayPal, etc.)
            }
        });

        return redirect()->route('reservations.index')
            ->with('success', 'Réservation annulée avec succès');
    }


}
