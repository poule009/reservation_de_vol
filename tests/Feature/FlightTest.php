<?php

namespace Tests\Feature;

use App\Models\Flight;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlightTest extends TestCase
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

    public function test_flights_index_requires_authentication(): void
    {
        $response = $this->get(route('flights.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_see_flights(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $flight = $this->createFlight();

        $response = $this->actingAs($user)->get(route('flights.index'));

        $response->assertStatus(200);
        $response->assertSee($flight->flight_number);
    }

    public function test_flights_can_be_filtered_by_departure(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $cdgFlight = $this->createFlight(['departure_airport' => 'CDG']);
        $orlyFlight = $this->createFlight(['departure_airport' => 'ORY', 'flight_number' => 'AF999']);

        $response = $this->actingAs($user)->get(route('flights.index', ['departure' => 'CDG']));

        $response->assertStatus(200);
        $response->assertSee('CDG');
    }

    public function test_flight_show_displays_details(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        $flight = $this->createFlight();

        $response = $this->actingAs($user)->get(route('flights.show', $flight));

        $response->assertStatus(200);
        $response->assertSee($flight->flight_number);
        $response->assertSee($flight->airline);
    }

    public function test_flight_is_available_returns_correct_value(): void
    {
        $availableFlight = $this->createFlight();
        $this->assertTrue($availableFlight->isAvailable());

        $fullFlight = $this->createFlight([
            'available_seats' => 0,
            'flight_number' => 'XX001',
        ]);
        $this->assertFalse($fullFlight->isAvailable());

        $pastFlight = $this->createFlight([
            'departure_time' => now()->subDay(),
            'arrival_time' => now()->subDay()->addHours(2),
            'flight_number' => 'XX002',
        ]);
        $this->assertFalse($pastFlight->isAvailable());
    }

    public function test_flight_occupancy_percentage(): void
    {
        $flight = $this->createFlight([
            'total_seats' => 100,
            'available_seats' => 75,
        ]);

        $this->assertEquals(25.0, $flight->getOccupancyPercentage());
    }

    public function test_flight_decrement_seats(): void
    {
        $flight = $this->createFlight(['available_seats' => 10]);

        $result = $flight->decrementSeats(3);
        $this->assertTrue($result);
        $this->assertEquals(7, $flight->fresh()->available_seats);

        $result = $flight->fresh()->decrementSeats(20);
        $this->assertFalse($result);
    }

    public function test_flight_increment_seats_does_not_exceed_total(): void
    {
        $flight = $this->createFlight([
            'total_seats' => 100,
            'available_seats' => 98,
        ]);

        $flight->incrementSeats(5);
        $this->assertEquals(100, $flight->fresh()->available_seats);
    }
}
