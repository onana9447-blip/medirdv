<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AvailabilityController extends Controller
{
    public const DAYS = [1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi', 0 => 'Dimanche'];
    public const DURATIONS = [10, 15, 20, 30, 45, 60, 90, 120];

    public function edit(Request $request)
    {
        $doctor = $request->user()->doctor()->firstOrFail();
        $rules = $doctor->availabilities()->whereNull('available_on')->get()->keyBy('day_of_week');
        $schedule = [];
        foreach (array_keys(self::DAYS) as $day) {
            $rule = $rules->get($day);
            $schedule[$day] = [
                'is_available' => $rule ? $rule->is_available : false,
                'start_time' => $rule ? substr($rule->start_time, 0, 5) : '09:00',
                'end_time' => $rule ? substr($rule->end_time, 0, 5) : '17:00',
                'slot_duration' => $rule ? (int) $rule->slot_duration : 30,
            ];
        }

        return view('doctor.availability', [
            'days' => self::DAYS,
            'schedule' => $schedule,
            'durations' => self::DURATIONS,
        ]);
    }

    public function update(Request $request)
    {
        $doctor = $request->user()->doctor()->firstOrFail();

        $rules = [];
        $messages = [];
        foreach (array_keys(self::DAYS) as $day) {
            if ($request->boolean("days.$day.available")) {
                $rules["days.$day.start_time"] = ['required', 'date_format:H:i'];
                $rules["days.$day.end_time"] = ['required', 'date_format:H:i', "after:days.$day.start_time"];
                $rules["days.$day.slot_duration"] = ['required', 'integer', Rule::in(self::DURATIONS)];

                $messages["days.$day.start_time.required"] = 'Indiquez l’heure de début pour ce jour.';
                $messages["days.$day.start_time.date_format"] = 'L’heure de début est invalide.';
                $messages["days.$day.end_time.required"] = 'Indiquez l’heure de fin pour ce jour.';
                $messages["days.$day.end_time.date_format"] = 'L’heure de fin est invalide.';
                $messages["days.$day.end_time.after"] = 'L’heure de fin doit être après l’heure de début.';
                $messages["days.$day.slot_duration.required"] = 'Choisissez la durée d’un créneau.';
                $messages["days.$day.slot_duration.integer"] = 'La durée d’un créneau est invalide.';
                $messages["days.$day.slot_duration.in"] = 'Choisissez une durée de créneau proposée.';
            }
        }

        $data = $request->validate($rules, $messages);

        foreach (array_keys(self::DAYS) as $day) {
            $existing = $doctor->availabilities()->whereNull('available_on')->where('day_of_week', $day)->first();

            if (! $request->boolean("days.$day.available")) {
                if ($existing) {
                    $existing->update(['is_available' => false]);
                }
                continue;
            }

            $values = [
                'start_time' => $data['days'][$day]['start_time'],
                'end_time' => $data['days'][$day]['end_time'],
                'slot_duration' => (int) $data['days'][$day]['slot_duration'],
                'is_available' => true,
            ];

            if ($existing) {
                $existing->update($values);
            } else {
                $doctor->availabilities()->create($values + [
                    'day_of_week' => $day,
                    'available_on' => null,
                ]);
            }
        }

        return redirect()->route('doctor.availability.edit')->with('status', 'Vos disponibilités ont été enregistrées.');
    }
}
