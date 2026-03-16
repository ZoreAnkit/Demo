<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Services\AppointmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AppointmentController extends Controller
{

    public $appointmentService;
    public function __construct(AppointmentService $appointmentService)
    {
        $this->appointmentService = $appointmentService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Log::info('Fetching all appointments');
        $appointments = Appointment::all();
        return response()->json($appointments);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'appointment_time' => 'required|date',
            'doctor_id' => 'required|integer|exists:doctors,id',
            'clinic_id' => 'required|integer|exists:clinics,id',
        ]);
        Log::info('Creating a new appointment', ['data' => $request->all()]);

        $appointmentExists = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_time', $request->appointment_time)
            ->exists();

        if($appointmentExists) {
            Log::warning('Appointment already exists for doctor at the given time', ['doctor_id' => $request->doctor_id, 'appointment_time' => $request->appointment_time]);
            return response()->json(['error' => 'Appointment already exists for this doctor at the given time'], 409);
        }

        $appointment = $this->appointmentService->createAppointment($request->all());

        return response()->json($appointment, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
