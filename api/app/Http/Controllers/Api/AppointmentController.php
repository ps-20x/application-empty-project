<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\AppointmentConfirmationMail;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index()
    {
        $appointments = Appointment::all()->map(function ($appointment) {
            $appointment->load('service');
            $appointment->load('healthProfessional');

            return $appointment;
        });

        return response()->json($appointments);
    }

    /**
     * Store a newly created appointment.
     */
    public function store(Request $request): JsonResponse
    {
        $requestData = $request->all();
        $appointment = Appointment::create([
            'service_id' => $requestData['service_id'],
            'health_professional_id' => $requestData['health_professional_id'],
            'starts_at' => $requestData['starts_at'],
            'customer_email' => $requestData['customer_email'],
        ]);

        Mail::to($requestData['customer_email'])->sendNow(new AppointmentConfirmationMail($appointment));

        return response()->json([
            'message' => 'Appointment booked successfully',
            'appointment' => $appointment,
        ], 201);
    }
}
