<?php

namespace App\Services;

use App\Jobs\ProcessAppointmentJob;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class AppointmentService
{
    public function createAppointment($data)
    {
        Log::info('Creating appointment with data: ' . json_encode($data));
        $appointment = \App\Models\Appointment::create($data);

        ProcessAppointmentJob::dispatch($appointment)->delay(now()->addSeconds(10));

        return $appointment;
    }
}
