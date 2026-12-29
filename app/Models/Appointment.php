<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    public const STATUSES = ['pending','confirmed','cancelled','completed'];
    protected $fillable = ['doctor_id','patient_id','starts_at','ends_at','reason','status','payment_status','payment_method','payment_reference','paid_at'];
    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'paid_at' => 'datetime'];
    public function doctor() { return $this->belongsTo(Doctor::class); }
    public function patient() { return $this->belongsTo(User::class, 'patient_id'); }
}
