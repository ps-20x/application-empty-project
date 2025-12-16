<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\AppointmentConfirmationMail;
use App\Models\HealthProfessional;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;

class HealthProfessionalController extends Controller
{
    /**
     * Display a listing of health professionals.
     */
    public function index(): JsonResponse
    {
        $healthProfessionals = HealthProfessional::orderBy('name')->get();

        return response()->json($healthProfessionals);
    }
}
