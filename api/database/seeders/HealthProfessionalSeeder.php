<?php

namespace Database\Seeders;

use App\Models\HealthProfessional;
use Illuminate\Database\Seeder;

class HealthProfessionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HealthProfessional::create([
            'id' => 5000,
            'name' => 'Dr. Sarah Johnson',
            'email' => 'sarah.johnson@clinic.com',
        ]);

        HealthProfessional::create([
            'name' => 'Dr. Michael Chen',
            'email' => 'michael.chen@clinic.com',
        ]);

        HealthProfessional::create([
            'name' => 'Dr. Emily Rodriguez',
            'email' => 'emily.rodriguez@clinic.com',
        ]);

        HealthProfessional::create([
            'name' => 'Dr. James Wilson',
            'email' => 'james.wilson@clinic.com',
        ]);

        HealthProfessional::create([
            'name' => 'Dr. Lisa Anderson',
            'email' => 'lisa.anderson@clinic.com',
        ]);
    }
}
