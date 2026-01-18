<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\User;
use App\Models\BarberAvailability;
use App\Models\SalonClosure;
use App\Models\ActivityLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class BarberAvailabilityCalendarApiTest extends TestCase
{
    use RefreshDatabase;

    private $user;
    private $barber;
    private $token;

    protected function setUp(): void
    {
        parent::setUp();

        // Create user
        $this->user = User::factory()->create([
            'role' => 'BARBER',
        ]);

        // Create barber
        $this->barber = Barber::factory()->create([
            'id_user' => $this->user->id,
        ]);

        // Create token
        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    /**
     * Test 1: GET /api/barber/me/working-hours
     */
    public function test_get_working_hours()
    {
        // Create availabilities
        BarberAvailability::create([
            'id_barber' => $this->barber->id_barber,
            'day_of_week' => 1,
            'start_time' => Carbon::createFromFormat('H:i', '09:00'),
            'end_time' => Carbon::createFromFormat('H:i', '18:00'),
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson('/api/barber/me/working-hours');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Working hours retrieved successfully',
        ]);
        $response->assertJsonStructure([
            'data' => ['barber_id', 'barber_name', 'working_hours'],
        ]);
    }

    /**
     * Test 2: PUT /api/barber/me/working-hours
     */
    public function test_update_working_hours()
    {
        $data = [
            'working_hours' => [
                [
                    'day_of_week' => 1,
                    'is_active' => true,
                    'start_time' => '09:00',
                    'end_time' => '18:00',
                ],
                [
                    'day_of_week' => 2,
                    'is_active' => true,
                    'start_time' => '09:00',
                    'end_time' => '18:00',
                ],
                [
                    'day_of_week' => 0,
                    'is_active' => false,
                    'start_time' => null,
                    'end_time' => null,
                ],
            ],
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson('/api/barber/me/working-hours', $data);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Working hours updated successfully',
        ]);

        // Verify database
        $this->assertDatabaseHas('barber_availabilities', [
            'id_barber' => $this->barber->id_barber,
            'day_of_week' => 1,
        ]);
    }

    /**
     * Test 3: PUT /api/barber/me/auto-breaks
     */
    public function test_update_auto_breaks()
    {
        $data = [
            'enable_auto_breaks' => true,
            'break_duration' => 15,
            'break_interval_hours' => 4,
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson('/api/barber/me/auto-breaks', $data);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Auto breaks configuration updated successfully',
            'data' => [
                'enable_auto_breaks' => true,
                'break_duration' => 15,
                'break_interval_hours' => 4,
            ],
        ]);
    }

    /**
     * Test 4: GET /api/barber/me/holidays
     */
    public function test_get_holidays()
    {
        SalonClosure::create([
            'id_salon' => $this->barber->id_salon,
            'closure_date' => Carbon::now()->addDays(10),
            'end_time' => Carbon::now()->addDays(15),
            'reason' => 'Vacances',
            'description' => 'Vacances en montagne',
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson('/api/barber/me/holidays');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Holidays retrieved successfully',
        ]);
        $response->assertJsonStructure([
            'data' => ['barber_id', 'total_holidays', 'holidays'],
        ]);
    }

    /**
     * Test 5: POST /api/barber/me/holidays
     */
    public function test_create_holiday()
    {
        $data = [
            'start_date' => now()->addDays(10)->format('Y-m-d'),
            'end_date' => now()->addDays(15)->format('Y-m-d'),
            'reason' => 'Vacances',
            'description' => 'Vacances en montagne avec la famille',
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->postJson('/api/barber/me/holidays', $data);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Holiday created successfully',
        ]);

        // Verify activity log
        $this->assertDatabaseHas('activity_logs', [
            'id_user' => $this->user->id,
            'action' => 'barber.create_holiday',
        ]);
    }

    /**
     * Test 6: DELETE /api/barber/me/holidays/{holidayId}
     */
    public function test_delete_holiday()
    {
        $holiday = SalonClosure::create([
            'id_salon' => $this->barber->id_salon,
            'closure_date' => Carbon::now()->addDays(10),
            'end_time' => Carbon::now()->addDays(15),
            'reason' => 'Vacances',
            'description' => 'Vacances',
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->deleteJson("/api/barber/me/holidays/{$holiday->id_closure}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Holiday deleted successfully',
        ]);

        // Verify deletion
        $this->assertDatabaseMissing('salon_closures', [
            'id_closure' => $holiday->id_closure,
        ]);
    }

    /**
     * Test 7: PUT /api/barber/me/calendar-sync
     */
    public function test_update_calendar_sync()
    {
        $data = [
            'google_calendar_enabled' => true,
            'outlook_calendar_enabled' => false,
            'apple_calendar_enabled' => false,
            'google_calendar_token' => 'ya29.a0AfH6SMB...',
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson('/api/barber/me/calendar-sync', $data);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Calendar sync updated successfully',
            'data' => [
                'google_enabled' => true,
                'outlook_enabled' => false,
                'apple_enabled' => false,
            ],
        ]);
    }

    /**
     * Test 8: GET /api/barber/me/schedule
     */
    public function test_get_my_schedule()
    {
        // Create availability
        BarberAvailability::create([
            'id_barber' => $this->barber->id_barber,
            'day_of_week' => 1,
            'start_time' => Carbon::createFromFormat('H:i', '09:00'),
            'end_time' => Carbon::createFromFormat('H:i', '18:00'),
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->getJson('/api/barber/me/schedule');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Schedule retrieved successfully',
        ]);
        $response->assertJsonStructure([
            'data' => [
                'barber_id',
                'barber_name',
                'working_hours',
                'upcoming_reservations',
                'holidays',
                'total_reservations_next_7_days',
            ],
        ]);
    }

    /**
     * Test: Unauthorized access without token
     */
    public function test_unauthorized_access()
    {
        $response = $this->getJson('/api/barber/me/working-hours');

        $response->assertStatus(401);
    }

    /**
     * Test: Invalid token
     */
    public function test_invalid_token()
    {
        $response = $this->withHeader('Authorization', 'Bearer invalid_token')
            ->getJson('/api/barber/me/working-hours');

        $response->assertStatus(401);
    }

    /**
     * Test: Validation error on update working hours
     */
    public function test_validation_error_update_working_hours()
    {
        $data = [
            'working_hours' => [
                [
                    'day_of_week' => 1,
                    'is_active' => true,
                    'start_time' => '25:00', // Invalid hour
                    'end_time' => '18:00',
                ],
            ],
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->putJson('/api/barber/me/working-hours', $data);

        $response->assertStatus(422);
    }

    /**
     * Test: Create holiday in the past (should fail)
     */
    public function test_create_holiday_in_past()
    {
        $data = [
            'start_date' => now()->subDays(5)->format('Y-m-d'),
            'end_date' => now()->subDays(1)->format('Y-m-d'),
            'reason' => 'Vacances',
        ];

        $response = $this->withHeader('Authorization', 'Bearer ' . $this->token)
            ->postJson('/api/barber/me/holidays', $data);

        $response->assertStatus(422);
    }
}
