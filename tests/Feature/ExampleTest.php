<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{Doctor, Specialty, User, DoctorAvailability, Appointment};
use Carbon\Carbon;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_doctor_dashboard_renders_weekly_calendar_for_own_appointments(): void
    {
        $specialty = Specialty::create(['name'=>'Cardiologie','slug'=>'cardiologie']);
        $user = User::factory()->create(['role'=>'doctor']);
        $doctor = Doctor::create(['user_id'=>$user->id,'specialty_id'=>$specialty->id,'clinic_address'=>'Casablanca']);
        $patient = User::factory()->create(['role'=>'patient']);
        DoctorAvailability::create(['doctor_id'=>$doctor->id,'day_of_week'=>today()->dayOfWeek,'start_time'=>'09:00','end_time'=>'17:00','slot_duration'=>30]);
        $start = today()->addDays(1)->setTime(10,0);
        Appointment::create(['doctor_id'=>$doctor->id,'patient_id'=>$patient->id,'starts_at'=>$start,'ends_at'=>$start->copy()->addMinutes(30),'status'=>'confirmed']);

        $this->actingAs($user)->get('/medecin')->assertOk()->assertSee('Rendez-vous')->assertSee($patient->name);
    }
}
