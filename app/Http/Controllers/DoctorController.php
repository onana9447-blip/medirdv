<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\Appointment;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $doctors = Doctor::with(['user','specialty'])->withAvg('reviews','rating')->withCount('reviews')->where('is_active',true)
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.trim($request->q).'%';
                $q->where(function ($query) use ($term) {
                    $query->whereHas('user', fn($u) => $u->where('name', 'like', $term))
                        ->orWhereHas('specialty', fn($s) => $s->where('name', 'like', $term));
                });
            })
            ->when($request->filled('specialty'), fn($q) => $q->where('specialty_id',$request->specialty))->paginate(12)->withQueryString();
        return view('doctors.index', ['doctors'=>$doctors,'specialties'=>Specialty::where('is_active',true)->orderBy('name')->get()]);
    }
    public function show(Doctor $doctor, Request $request)
    {
        abort_unless($doctor->is_active,404);
        $doctor->load(['user','specialty']);
        $reviews = $doctor->reviews()->with('patient')->orderByDesc('created_at')->orderByDesc('id')->get();
        $ratingAvg = $reviews->count() ? round((float) $reviews->avg('rating'), 1) : null;
        $ratingCount = $reviews->count();
        $userReview = null;
        $canReview = false;
        if ($request->user() && $request->user()->role === 'patient') {
            $userReview = $reviews->firstWhere('patient_id', $request->user()->id);
            $canReview = !$userReview && $doctor->appointments()->where('patient_id', $request->user()->id)->whereIn('status',['confirmed','completed'])->exists();
        }
        return view('doctors.show', compact('doctor','reviews','ratingAvg','ratingCount','userReview','canReview'));
    }
    public function dashboard(Request $request)
    {
        $doctor = $request->user()->doctor()->with('specialty')->firstOrFail();
        $weekStart = request()->date ? \Carbon\Carbon::parse(request()->date)->startOfWeek() : today()->startOfWeek();
        $weekEnd = $weekStart->copy()->endOfWeek();
        $appointments = Appointment::with('patient')->where('doctor_id',$doctor->id)->whereBetween('starts_at',[$weekStart,$weekEnd])->whereIn('status',['pending','confirmed','completed'])->orderBy('starts_at')->get();
        return view('doctor.dashboard', ['doctor'=>$doctor,'weekStart'=>$weekStart,'weekEnd'=>$weekEnd,'weekAppointments'=>$appointments,'todayAppointments'=>$appointments->where('starts_at','>=',today())->where('starts_at','<',today()->copy()->addDay()),'pending'=>Appointment::where('doctor_id',$doctor->id)->where('status','pending')->count(),'pendingRequests'=>Appointment::with('patient')->where('doctor_id',$doctor->id)->where('status','pending')->orderBy('starts_at')->get(),'patients'=>Appointment::where('doctor_id',$doctor->id)->distinct('patient_id')->count('patient_id'),'upcoming'=>Appointment::with('patient')->where('doctor_id',$doctor->id)->where('starts_at','>',now())->whereIn('status',['pending','confirmed'])->orderBy('starts_at')->take(8)->get()]);
    }
    public function updateProfile(Request $request)
    {
        $doctor = $request->user()->doctor()->firstOrFail();
        $data = $request->validate(['phone'=>['nullable','string','max:30'],'specialty_id'=>['required','exists:specialties,id'],'clinic_address'=>['required','string','max:255'],'bio'=>['nullable','string','max:5000'],'consultation_fee'=>['required','numeric','min:0','max:999999'],'experience_years'=>['required','integer','min:0','max:80']]);
        $request->user()->update(['phone'=>$data['phone'] ?? null]); $doctor->update(collect($data)->except('phone')->all());
        return back()->with('status','Profil mis à jour.');
    }
}
