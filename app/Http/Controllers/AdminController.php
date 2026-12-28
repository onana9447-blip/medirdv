<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'patients' => User::where('role','patient')->count(), 'doctorsCount' => Doctor::count(),
            'appointmentsCount' => Appointment::count(), 'pending' => Appointment::where('status','pending')->count(),
            'confirmed' => Appointment::where('status','confirmed')->count(), 'cancelled' => Appointment::where('status','cancelled')->count(),
            'recent' => Appointment::with(['doctor.user','patient'])->latest('starts_at')->take(8)->get(),
            'doctors' => Doctor::with(['user','specialty'])->latest()->take(8)->get(),
        ]);
    }
}
