<?php

namespace Tests\Feature;

use App\Models\Flight;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    private function createFlight(array $overrides = []): Flight
    {
        return Flight::create(array_merge([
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
            'available_seats' => 180,
            'status' => 'scheduled',
        ], $overrides));
    }

    private function createReservation(User $user, Flight $flight, array $overrides = []): Reservation
    {
        return Reservation::create(array_merge([
            'user_id' => $user->id,
            'flight_id' => $flight->id,
            'booking_reference' => Reservation::generateBookingReference(),
            'passenger_first_name' => 'Jean',
            'passenger_last_name' => 'Dupont',
            'passenger_phone' => '+221770000000',
            'passenger_email' => 'jean@example.com',
            'status' => 'pending',
            'total_amount' => $flight->price,
            'booking_date' => now(),
        ], $overrides));
    }

    public function test_reservations_index_requires_authentication(): void
    {
        $response = $this->get(route('reservations.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_see_own_reservations(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $flight = $this->createFlight();
        $reservation = $this->createReservation($user, $flight);

        $response = $this->actingAs($user)->get(route('reservations.index'));

        $response->assertStatus(200);
        $response->assertSee($reservation->booking_reference);
    }

    public function test_user_cannot_see_other_users_reservation(): void
    {
        /** @var User $user1 */
        $user1 = User::factory()->create();
        /** @var User $user2 */
        $user2 = User::factory()->create();
        $flight = $this->createFlight();
        $reservation = $this->createReservation($user1, $flight);

        $response = $this->actingAs($user2)->get(route('reservations.show', $reservation));

        $response->assertStatus(403);
    }

    public function test_user_can_create_reservation(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $flight = $this->createFlight();

        $response = $this->actingAs($user)->get(route('reservations.create', $flight));
        $response->assertStatus(200);

        $response = $this->actingAs($user)->post(route('reservations.store', $flight), [
            'passenger_first_name' => 'Marie',
            'passenger_last_name' => 'Diallo',
            'passenger_phone' => '+221771234567',
            'passenger_email' => 'marie@example.com',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reservations', [
            'user_id' => $user->id,
            'flight_id' => $flight->id,
            'passenger_first_name' => 'Marie',
            'passenger_last_name' => 'Diallo',
            'status' => 'pending',
        ]);
    }

    public function test_reservation_requires_valid_passenger_data(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $flight = $this->createFlight();

        $response = $this->actingAs($user)->post(route('reservations.store', $flight), [
            'passenger_first_name' => '',
            'passenger_last_name' => '',
            'passenger_phone' => '',
        ]);

        $response->assertSessionHasErrors(['passenger_first_name', 'passenger_last_name', 'passenger_phone']);
    }

    public function test_cannot_reserve_unavailable_flight(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $flight = $this->createFlight(['available_seats' => 0]);

        $response = $this->actingAs($user)->post(route('reservations.store', $flight), [
            'passenger_first_name' => 'Marie',
            'passenger_last_name' => 'Diallo',
            'passenger_phone' => '+221771234567',
        ]);

        $response->assertRedirect(route('flights.index'));
        $response->assertSessionHas('error');
    }

    public function test_cannot_reserve_past_flight(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $flight = $this->createFlight([
            'departure_time' => now()->subDay(),
            'arrival_time' => now()->subDay()->addHours(2),
        ]);

        $response = $this->actingAs($user)->post(route('reservations.store', $flight), [
            'passenger_first_name' => 'Marie',
            'passenger_last_name' => 'Diallo',
            'passenger_phone' => '+221771234567',
        ]);

        $response->assertRedirect(route('flights.index'));
    }

    public function test_user_can_cancel_pending_reservation(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $flight = $this->createFlight();
        $reservation = $this->createReservation($user, $flight);

        $response = $this->actingAs($user)->delete(route('reservations.destroy', $reservation));

        $response->assertRedirect(route('reservations.index'));
        $this->assertEquals('cancelled', $reservation->fresh()->status);
    }

    public function test_booking_reference_is_unique(): void
    {
        $ref1 = Reservation::generateBookingReference();
        $ref2 = Reservation::generateBookingReference();

        $this->assertNotEquals($ref1, $ref2);
        $this->assertEquals(9, strlen($ref1));
    }

    public function test_reservation_can_be_modified_only_when_pending(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $flight = $this->createFlight();

        $pendingReservation = $this->createReservation($user, $flight, ['status' => 'pending']);
        $this->assertTrue($pendingReservation->canBeModified());

        $confirmedReservation = $this->createReservation($user, $flight, ['status' => 'confirmed']);
        $this->assertFalse($confirmedReservation->canBeModified());

        $cancelledReservation = $this->createReservation($user, $flight, ['status' => 'cancelled']);
        $this->assertFalse($cancelledReservation->canBeModified());
    }

    public function test_reservation_cancel_releases_seats(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $flight = $this->createFlight(['available_seats' => 178]);
        $reservation = $this->createReservation($user, $flight);

        // Créer 2 sièges réservés
        $seat1 = \App\Models\Seat::create([
            'flight_id' => $flight->id,
            'reservation_id' => $reservation->id,
            'seat_number' => '1A',
            'seat_class' => 'business',
            'status' => 'reserved',
            'extra_charge' => 50000,
        ]);
        $seat2 = \App\Models\Seat::create([
            'flight_id' => $flight->id,
            'reservation_id' => $reservation->id,
            'seat_number' => '1B',
            'seat_class' => 'business',
            'status' => 'reserved',
            'extra_charge' => 50000,
        ]);

        $reservation->cancel();

        $this->assertEquals('cancelled', $reservation->fresh()->status);
        $this->assertEquals('available', $seat1->fresh()->status);
        $this->assertNull($seat1->fresh()->reservation_id);
        $this->assertEquals('available', $seat2->fresh()->status);
        $this->assertEquals(180, $flight->fresh()->available_seats);
    }
}
