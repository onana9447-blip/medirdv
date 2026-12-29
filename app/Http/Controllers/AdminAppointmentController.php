<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AdminAppointmentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('statut');
        if (! in_array($status, Appointment::STATUSES, true)) {
            $status = null;
        }

        $appointments = Appointment::with(['doctor.user', 'doctor.specialty', 'patient'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('starts_at')
            ->paginate(15)
            ->withQueryString();

        $counts = Appointment::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.appointments', [
            'appointments' => $appointments,
            'status' => $status,
            'counts' => $counts,
        ]);
    }
}
