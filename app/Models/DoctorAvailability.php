<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorAvailability extends Model
{
    protected $fillable = ['doctor_id','day_of_week','start_time','end_time','slot_duration','available_on','is_available'];
    protected $casts = ['available_on' => 'date', 'is_available' => 'boolean'];
    public function doctor() { return $this->belongsTo(Doctor::class); }
}
