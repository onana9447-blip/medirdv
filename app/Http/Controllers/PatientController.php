<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function dashboard(Request $request)
    {
        $appointments = Appointment::with(['doctor.user','doctor.specialty'])->where('patient_id',$request->user()->id)->orderByDesc('starts_at')->get();
        return view('patient.dashboard',['appointments'=>$appointments,'upcoming'=>$appointments->where('starts_at','>',now())->whereIn('status',['pending','confirmed']),'pending'=>$appointments->where('status','pending')->count(),'confirmed'=>$appointments->where('status','confirmed')->count()]);
    }
}
