<?php

namespace App\Http\Controllers;

use App\Mail\AppointmentCancelled;
use App\Mail\AppointmentConfirmed;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    public function slots(Doctor $doctor, Request $request, AvailabilityService $availability)
    {
        $data = $request->validate(['date' => ['required','date','after_or_equal:today']]);
        return response()->json($availability->slots($doctor, $data['date']));
    }

    public function store(Request $request, Doctor $doctor, AvailabilityService $availability)
    {
        abort_unless($request->user()->role === 'patient' && $doctor->is_active, 403);
        $data = $request->validate(['date' => ['required','date','after_or_equal:today'], 'time' => ['required','date_format:H:i'], 'reason' => ['nullable','string','max:2000']]);
        $start = Carbon::parse($data['date'].' '.$data['time']);
        DB::transaction(function () use ($request, $doctor, $data, $start, $availability) {
            Doctor::whereKey($doctor->id)->lockForUpdate()->firstOrFail();
            if (!in_array($data['time'], $availability->slots($doctor, $data['date']), true)) throw ValidationException::withMessages(['time' => 'Ce créneau n’est plus disponible.']);
            $rule = $doctor->availabilities()->where('is_available', true)->where('day_of_week', $start->dayOfWeek)->where(fn($q)=>$q->whereNull('available_on')->orWhereDate('available_on',$data['date']))->firstOrFail();
            Appointment::create(['doctor_id' => $doctor->id, 'patient_id' => $request->user()->id, 'starts_at' => $start, 'ends_at' => $start->copy()->addMinutes($rule->slot_duration), 'reason' => $data['reason'] ?? null, 'status' => 'pending']);
        });
        return redirect()->route('patient.dashboard')->with('status', 'Rendez-vous demandé avec succès.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        abort_unless($request->user()->role === 'admin' || $request->user()->doctor?->id === $appointment->doctor_id, 403);
        $data = $request->validate(['status' => ['required','in:confirmed,cancelled,completed']]);
        $allowed = ['pending' => ['confirmed', 'cancelled', 'completed'], 'confirmed' => ['cancelled', 'completed']];
        abort_unless(in_array($data['status'], $allowed[$appointment->status] ?? [], true), 422, 'Ce changement de statut n’est pas autorisé.');
        $appointment->update($data);
        $message = 'Statut du rendez-vous mis à jour.';
        if ($data['status'] === 'confirmed') {
            $appointment->load(['doctor.user', 'doctor.specialty', 'patient']);
            try {
                Mail::to($appointment->patient->email)->send(new AppointmentConfirmed($appointment));
                $message .= ' Email de confirmation envoyé à '.$appointment->patient->email.'.';
            } catch (\Throwable $e) {
                Log::warning('Échec de l’envoi de l’email de confirmation : '.$e->getMessage());
                $message .= ' Email non envoyé : vérifiez les paramètres email.';
            }
        } elseif ($data['status'] === 'cancelled') {
            $appointment->load(['doctor.user', 'doctor.specialty', 'patient']);
            $cancelledBy = $request->user()->role === 'admin' ? 'admin' : 'doctor';
            try {
                Mail::to($appointment->patient->email)->send(new AppointmentCancelled($appointment, $cancelledBy));
                $message = 'Rendez-vous annulé. Un email d’information a été envoyé à '.$appointment->patient->email.'.';
            } catch (\Throwable $e) {
                Log::warning('Échec de l’envoi de l’email d’annulation : '.$e->getMessage());
                $message = 'Rendez-vous annulé. Email non envoyé : vérifiez les paramètres email.';
            }
        }
        return back()->with('status', $message);
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        abort_unless($appointment->patient_id === $request->user()->id, 403);
        abort_unless($appointment->status === 'pending' && $appointment->starts_at->gt(now()->addHours(24)), 422, 'L’annulation doit intervenir au moins 24 heures avant le rendez-vous.');
        $appointment->update(['status' => 'cancelled']);
        $appointment->load(['doctor.user', 'doctor.specialty', 'patient']);
        $message = 'Rendez-vous annulé.';
        try {
            Mail::to($appointment->patient->email)->send(new AppointmentCancelled($appointment, 'patient'));
            $message .= ' Un email récapitulatif vous a été envoyé à '.$appointment->patient->email.'.';
        } catch (\Throwable $e) {
            Log::warning('Échec de l’envoi de l’email d’annulation : '.$e->getMessage());
        }
        return back()->with('status', $message);
    }
}
