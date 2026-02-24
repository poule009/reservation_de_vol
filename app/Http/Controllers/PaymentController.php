<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Ticket;
use App\Services\PaymentService;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;
    protected TicketService $ticketService;

    public function __construct(PaymentService $paymentService, TicketService $ticketService)
    {
        $this->paymentService = $paymentService;
        $this->ticketService = $ticketService;
    }

    /**
     * Vérifie que la réservation appartient à l'utilisateur connecté
     */
    private function authorizeReservation(Reservation $reservation): void
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé');
        }
    }

    // Page de paiement pour une réservation
    public function create(Reservation $reservation)
    {
        $this->authorizeReservation($reservation);

        $reservation->load(['flight', 'seats']);

        // On calcule le montant à payer
        $montant = $reservation->total_amount;

        return view('payments.create', compact('reservation', 'montant'));
    }

    // Traitement du paiement et génération du ticket
    public function process(Request $request, Reservation $reservation)
    {
        $this->authorizeReservation($reservation);

        $request->validate([
            'payment_method' => ['required', 'in:card,mobile_money'],
        ]);

        $reservation->load(['flight', 'seats', 'user']);

        $result = $this->paymentService->processPayment($reservation, $request->all());

        if ($result['success']) {
            // Générer le ticket si pas déjà créé
            if (!$reservation->ticket) {
                $ticket = Ticket::create([
                    'reservation_id' => $reservation->id,
                    'numero_billet'  => Ticket::generateNumeroBillet(),
                    'issued_at'      => now(),
                    'pdf_path'       => null,
                ]);
            }

            return redirect()->route('payments.success', $reservation);
        } else {
            return back()->withErrors(['payment' => $result['message']]);
        }
    }

    // Page de succès après paiement
    public function success(Reservation $reservation)
    {
        $this->authorizeReservation($reservation);

        // Vérifier que la réservation est confirmée et payée
        if ($reservation->status !== 'confirmed' || !$reservation->payment || $reservation->payment->status !== 'completed') {
            abort(403, 'Accès non autorisé');
        }

        $reservation->load(['flight', 'seats', 'user', 'payment']);

        return view('payments.success', compact('reservation'));
    }

    // Téléchargement du ticket
    public function ticket(Reservation $reservation)
    {
        $this->authorizeReservation($reservation);

        // Vérifier que la réservation est confirmée et payée
        if ($reservation->status !== 'confirmed' || !$reservation->payment || $reservation->payment->status !== 'completed') {
            abort(403, 'Ticket non disponible');
        }

        return $this->ticketService->downloadTicket($reservation);
    }
}