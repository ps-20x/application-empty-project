<?php

namespace Tests\Feature\Controllers;

use App\Models\Appointment;
use App\Models\HealthProfessional;
use App\Models\Service;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_store_an_appointment()
    {
        HealthProfessional::factory()->create(['id' => 5000]);
        Service::factory()->create(['id' => 6000]);

        $payload = [
            'service_id' => 6000,
            'health_professional_id' => 5000,
            'starts_at' => '2024-07-01',
            'customer_email' => 'john.doe@example.com',
        ];

        $response = $this->postJson('/api/appointments', $payload);
        $response->assertCreated();

        $this->assertDatabaseHas('appointments', [
            'service_id' => $payload['service_id'],
            'health_professional_id' => $payload['health_professional_id'],
            'starts_at' => CarbonImmutable::parse($payload['starts_at'])->format('Y-m-d H:i:s'),
            'customer_email' => $payload['customer_email'],
        ]);

        $response->assertJsonFragment([
            'id' => Appointment::all()->last()->id,
        ]);
    }
}
