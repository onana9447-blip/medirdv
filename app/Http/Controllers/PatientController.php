<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Review;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function dashboard(Request $request)
    {
        $appointments = Appointment::with(['doctor.user','doctor.specialty'])->where('patient_id',$request->user()->id)->orderByDesc('starts_at')->get();
        $reviewedDoctorIds = Review::where('patient_id',$request->user()->id)->pluck('doctor_id')->all();
        return view('patient.dashboard',['appointments'=>$appointments,'reviewedDoctorIds'=>$reviewedDoctorIds,'upcoming'=>$appointments->where('starts_at','>',now())->whereIn('status',['pending','confirmed']),'pending'=>$appointments->where('status','pending')->count(),'confirmed'=>$appointments->where('status','confirmed')->count()]);
    }
}
