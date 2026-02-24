<?php

namespace Tests\Feature;

use App\Models\Flight;
use App\Models\Reservation;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeatTest extends TestCase
{
    use RefreshDatabase;

    private function createFlightWithSeats(): array
    {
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
            'total_seats' => 6,
            'available_seats' => 6,
            'status' => 'scheduled',
        ]);

        $seats = [];
        foreach (['1A', '1B', '1C'] as $seatNumber) {
            $seats[] = Seat::create([
                'flight_id' => $flight->id,
                'seat_number' => $seatNumber,
                'seat_class' => 'economy',
                'status' => 'available',
                'extra_charge' => 0,
                'is_window' => $seatNumber === '1A',
                'is_aisle' => $seatNumber === '1C',
            ]);
        }

        return ['flight' => $flight, 'seats' => $seats];
    }

    public function test_seat_selection_requires_authentication(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $data = $this->createFlightWithSeats();

        $reservation = Reservation::create([
            'user_id' => $user->id,
            'flight_id' => $data['flight']->id,
            'booking_reference' => Reservation::generateBookingReference(),
            'passenger_first_name' => 'Jean',
            'passenger_last_name' => 'Dupont',
            'passenger_phone' => '+221770000000',
            'status' => 'pending',
            'total_amount' => 150000,
            'booking_date' => now(),
        ]);

        $response = $this->get(route('seats.select', $reservation));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_see_seat_selection_page(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $data = $this->createFlightWithSeats();

        $reservation = Reservation::create([
            'user_id' => $user->id,
            'flight_id' => $data['flight']->id,
            'booking_reference' => Reservation::generateBookingReference(),
            'passenger_first_name' => 'Jean',
            'passenger_last_name' => 'Dupont',
            'passenger_phone' => '+221770000000',
            'status' => 'pending',
            'total_amount' => 150000,
            'booking_date' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('seats.select', $reservation));
        $response->assertStatus(200);
    }

    public function test_user_cannot_access_another_users_seat_selection(): void
    {
        /** @var User $user1 */
        $user1 = User::factory()->create();
        /** @var User $user2 */
        $user2 = User::factory()->create();
        $data = $this->createFlightWithSeats();

        $reservation = Reservation::create([
            'user_id' => $user1->id,
            'flight_id' => $data['flight']->id,
            'booking_reference' => Reservation::generateBookingReference(),
            'passenger_first_name' => 'Jean',
            'passenger_last_name' => 'Dupont',
            'passenger_phone' => '+221770000000',
            'status' => 'pending',
            'total_amount' => 150000,
            'booking_date' => now(),
        ]);

        $response = $this->actingAs($user2)->get(route('seats.select', $reservation));
        $response->assertStatus(403);
    }

    public function test_user_can_reserve_seats(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $data = $this->createFlightWithSeats();

        $reservation = Reservation::create([
            'user_id' => $user->id,
            'flight_id' => $data['flight']->id,
            'booking_reference' => Reservation::generateBookingReference(),
            'passenger_first_name' => 'Jean',
            'passenger_last_name' => 'Dupont',
            'passenger_phone' => '+221770000000',
            'status' => 'pending',
            'total_amount' => 150000,
            'booking_date' => now(),
        ]);

        $response = $this->actingAs($user)->post(route('seats.store', $reservation), [
            'seats' => [$data['seats'][0]->id, $data['seats'][1]->id],
        ]);

        $response->assertRedirect(route('payments.create', $reservation));

        $this->assertEquals('reserved', $data['seats'][0]->fresh()->status);
        $this->assertEquals('reserved', $data['seats'][1]->fresh()->status);
        $this->assertEquals($reservation->id, $data['seats'][0]->fresh()->reservation_id);
    }

    public function test_seat_is_available_method(): void
    {
        $data = $this->createFlightWithSeats();
        $seat = $data['seats'][0];

        // Disponible
        $this->assertTrue($seat->isAvailable());

        // Réservé = pas disponible
        $seat->update(['status' => Seat::STATUS_RESERVED]);
        $this->assertFalse($seat->fresh()->isAvailable());

        // Sélectionné récemment = pas disponible
        $seat->update([
            'status' => Seat::STATUS_SELECTED,
            'selected_at' => now(),
        ]);
        $this->assertFalse($seat->fresh()->isAvailable());

        // Sélectionné il y a plus de 10 min = redevient disponible
        $seat->update([
            'status' => Seat::STATUS_SELECTED,
            'selected_at' => now()->subMinutes(15),
        ]);
        $this->assertTrue($seat->fresh()->isAvailable());
    }

    public function test_seat_temporary_selection(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $data = $this->createFlightWithSeats();
        $seat = $data['seats'][0];

        $result = $seat->selectTemporarily($user->id);

        $this->assertTrue($result);
        $this->assertEquals(Seat::STATUS_SELECTED, $seat->fresh()->status);
        $this->assertEquals($user->id, $seat->fresh()->selected_by);
        $this->assertNotNull($seat->fresh()->selected_at);
    }

    public function test_seat_release(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $data = $this->createFlightWithSeats();
        $seat = $data['seats'][0];

        $seat->selectTemporarily($user->id);
        $seat->release();

        $this->assertEquals(Seat::STATUS_AVAILABLE, $seat->fresh()->status);
        $this->assertNull($seat->fresh()->selected_by);
        $this->assertNull($seat->fresh()->selected_at);
    }

    public function test_release_expired_seats(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $data = $this->createFlightWithSeats();

        // Siège expiré (sélectionné il y a 15 min)
        $data['seats'][0]->update([
            'status' => Seat::STATUS_SELECTED,
            'selected_at' => now()->subMinutes(15),
            'selected_by' => $user->id,
        ]);

        // Siège encore valide (sélectionné il y a 5 min)
        $data['seats'][1]->update([
            'status' => Seat::STATUS_SELECTED,
            'selected_at' => now()->subMinutes(5),
            'selected_by' => $user->id,
        ]);

        $releasedCount = Seat::releaseExpiredSeats();

        $this->assertEquals(1, $releasedCount);
        $this->assertEquals(Seat::STATUS_AVAILABLE, $data['seats'][0]->fresh()->status);
        $this->assertEquals(Seat::STATUS_SELECTED, $data['seats'][1]->fresh()->status);
    }
}
