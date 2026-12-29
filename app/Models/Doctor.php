<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = ['user_id','specialty_id','photo_path','clinic_address','bio','consultation_fee','experience_years','is_active'];
    protected $casts = ['is_active' => 'boolean', 'consultation_fee' => 'decimal:2'];
    public function user() { return $this->belongsTo(User::class); }
    public function specialty() { return $this->belongsTo(Specialty::class); }
    public function appointments() { return $this->hasMany(Appointment::class); }
    public function availabilities() { return $this->hasMany(DoctorAvailability::class); }
    public function reviews() { return $this->hasMany(Review::class); }
}
