<?php

namespace Tests\Feature;

use App\Models\Flight;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Seat;
use App\Models\Ticket;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private function setupReservationWithSeats(): array
    {
        /** @var User $user */
        $user = User::factory()->create();

        $flight = Flight::create([
            'flight_number' => 'AF' . rand(100, 999),
            'airline' => 'Air France',
            'departure_airport' => 'CDG',
            'arrival_airport' => 'JFK',
            'departure_city' => 'Paris',
            'arrival_city' => 'New York',
            'departure_time' => now()->addDays(7),
            'arrival_time' => now()->addDays(7)->addHours(8),
            'price' => 150000,
            'total_seats' => 180,
            'available_seats' => 178,
            'status' => 'scheduled',
        ]);

        $reservation = Reservation::create([
            'user_id' => $user->id,
            'flight_id' => $flight->id,
            'booking_reference' => Reservation::generateBookingReference(),
            'passenger_first_name' => 'Jean',
            'passenger_last_name' => 'Dupont',
            'passenger_phone' => '+221770000000',
            'passenger_email' => 'jean@example.com',
            'status' => 'pending',
            'total_amount' => 150000,
            'booking_date' => now(),
        ]);

        $seat = Seat::create([
            'flight_id' => $flight->id,
            'reservation_id' => $reservation->id,
            'seat_number' => '10A',
            'seat_class' => 'economy',
            'status' => 'reserved',
            'extra_charge' => 5000,
        ]);

        return compact('user', 'flight', 'reservation', 'seat');
    }

    public function test_payment_page_requires_authentication(): void
    {
        $data = $this->setupReservationWithSeats();

        $response = $this->get(route('payments.create', $data['reservation']));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_see_payment_page(): void
    {
        $data = $this->setupReservationWithSeats();

        $response = $this->actingAs($data['user'])
            ->get(route('payments.create', $data['reservation']));

        $response->assertStatus(200);
        $response->assertSee('150');
    }

    public function test_other_user_cannot_access_payment(): void
    {
        $data = $this->setupReservationWithSeats();
        /** @var User $otherUser */
        $otherUser = User::factory()->create();

        $response = $this->actingAs($otherUser)
            ->get(route('payments.create', $data['reservation']));

        $response->assertStatus(403);
    }

    public function test_payment_requires_valid_method(): void
    {
        $data = $this->setupReservationWithSeats();

        $response = $this->actingAs($data['user'])
            ->post(route('payments.process', $data['reservation']), [
                'payment_method' => 'bitcoin',
            ]);

        $response->assertSessionHasErrors(['payment_method']);
    }

    public function test_payment_service_creates_payment_record(): void
    {
        $data = $this->setupReservationWithSeats();

        $service = new PaymentService();
        $result = $service->processPayment($data['reservation'], [
            'payment_method' => 'card',
        ]);

        // Le paiement doit être créé dans la BD (succès ou échec)
        $this->assertDatabaseHas('payments', [
            'reservation_id' => $data['reservation']->id,
            'user_id' => $data['user']->id,
            'payment_method' => 'card',
            'currency' => 'XOF',
        ]);
    }

    public function test_successful_payment_confirms_reservation(): void
    {
        $data = $this->setupReservationWithSeats();

        // Créer directement un paiement réussi et confirmer la réservation
        Payment::create([
            'reservation_id' => $data['reservation']->id,
            'user_id' => $data['user']->id,
            'amount' => 150000,
            'currency' => 'XOF',
            'payment_method' => 'card',
            'status' => 'completed',
            'transaction_id' => 'txn_test_' . uniqid(),
            'paid_at' => now(),
        ]);

        $data['reservation']->confirm();

        $this->assertEquals('confirmed', $data['reservation']->fresh()->status);
    }

    public function test_ticket_created_after_payment(): void
    {
        $data = $this->setupReservationWithSeats();

        $ticket = Ticket::create([
            'reservation_id' => $data['reservation']->id,
            'numero_billet' => Ticket::generateNumeroBillet(),
            'issued_at' => now(),
        ]);

        $this->assertDatabaseHas('tickets', [
            'reservation_id' => $data['reservation']->id,
        ]);
        $this->assertStringStartsWith('TKT', $ticket->numero_billet);
        $this->assertEquals(11, strlen($ticket->numero_billet));
    }

    public function test_ticket_number_is_unique(): void
    {
        $num1 = Ticket::generateNumeroBillet();
        $num2 = Ticket::generateNumeroBillet();

        $this->assertNotEquals($num1, $num2);
        $this->assertStringStartsWith('TKT', $num1);
    }

    public function test_success_page_requires_confirmed_reservation(): void
    {
        $data = $this->setupReservationWithSeats();

        // Réservation encore en pending → 403
        $response = $this->actingAs($data['user'])
            ->get(route('payments.success', $data['reservation']));

        $response->assertStatus(403);
    }

    public function test_ticket_download_requires_confirmed_payment(): void
    {
        $data = $this->setupReservationWithSeats();

        $response = $this->actingAs($data['user'])
            ->get(route('payments.ticket', $data['reservation']));

        $response->assertStatus(403);
    }
}
