<?php

namespace Tests\Unit;

use App\Models\Doctor;
use Mockery;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

class DoctorTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        Mockery::mock('alias:Illuminate\Support\Facades\App');
    }

    public function tearDown(): void
    {
        Mockery::close();

        // Doctor::truncate();

        parent::tearDown();
    }

    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {

        $this->assertTrue(true);
    }

    public function test_doctor_creation()
    {
        $doctor = new \App\Models\Doctor();
        $doctor->name = 'Dr. John Doe';
        $doctor->specialization = 'Cardiology';
        $doctor->clinic_id = 1;
        $doctor->save();

        $this->assertDatabaseHas('doctors', [
            'name' => 'Dr. John Doe',
            'specialization' => 'Cardiology',
            'clinic_id' => 1,
        ]);

        $doctor->delete();
    }
}
