<?php

namespace App\Services;

use App\Models\Doctor;
use Carbon\Carbon;

class AvailabilityService
{
    public function slots(Doctor $doctor, string $date): array
    {
        $day = Carbon::parse($date);
        if ($day->isPast() && !$day->isToday()) return [];
        $rule = $doctor->availabilities()->where('is_available', true)->where('day_of_week', $day->dayOfWeek)->where(fn ($q) => $q->whereNull('available_on')->orWhereDate('available_on', $date))->first();
        if (!$rule) return [];
        $start = Carbon::parse($date.' '.$rule->start_time);
        $end = Carbon::parse($date.' '.$rule->end_time);
        $taken = $doctor->appointments()->whereDate('starts_at', $date)->whereIn('status', ['pending','confirmed'])->pluck('starts_at')->map(fn ($d) => Carbon::parse($d)->format('H:i'))->all();
        $slots = [];
        while ($start->copy()->addMinutes($rule->slot_duration)->lte($end)) {
            if ($start->isFuture() && !in_array($start->format('H:i'), $taken, true)) $slots[] = $start->format('H:i');
            $start->addMinutes($rule->slot_duration);
        }
        return $slots;
    }
}
