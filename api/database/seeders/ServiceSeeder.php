<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::create([
            'id' => 6000,
            'name' => 'General Consultation',
            'duration' => 30,
            'description' => 'A general health consultation with a healthcare professional.',
        ]);

        Service::create([
            'name' => 'Cardiology Check-up',
            'duration' => 30,
            'description' => 'Comprehensive cardiovascular health assessment.',
        ]);

        Service::create([
            'name' => 'Dermatology Consultation',
            'duration' => 60,
            'description' => 'Skin health evaluation and treatment consultation.',
        ]);

        Service::create([
            'name' => 'Orthopedic Consultation',
            'duration' => 30,
            'description' => 'Musculoskeletal system evaluation and treatment.',
        ]);

        Service::create([
            'name' => 'Mental Health Counseling',
            'duration' => 30,
            'description' => 'Professional mental health support and counseling.',
        ]);
    }
}
