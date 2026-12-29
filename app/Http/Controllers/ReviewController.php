<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Doctor $doctor)
    {
        abort_unless($doctor->is_active, 404);
        abort_unless($request->user()->role === 'patient', 403);

        $reviewUrl = route('doctors.show', $doctor).'#avis';

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'rating.required' => 'Choisissez une note de 1 à 5 étoiles.',
            'rating.integer' => 'La note doit être un nombre entier.',
            'rating.min' => 'La note minimale est de 1 étoile.',
            'rating.max' => 'La note maximale est de 5 étoiles.',
            'comment.required' => 'Merci d’écrire un commentaire.',
            'comment.min' => 'Le commentaire est trop court.',
            'comment.max' => 'Le commentaire ne doit pas dépasser 1000 caractères.',
        ], ['rating' => 'note', 'comment' => 'commentaire']);

        $hasAppointment = Appointment::where('doctor_id', $doctor->id)
            ->where('patient_id', $request->user()->id)
            ->whereIn('status', ['confirmed', 'completed'])
            ->exists();

        if (!$hasAppointment) {
            return redirect()->to($reviewUrl)->withErrors(['review' => 'Vous pourrez laisser un avis après confirmation d’un rendez-vous avec ce médecin.']);
        }

        if (Review::where('doctor_id', $doctor->id)->where('patient_id', $request->user()->id)->exists()) {
            return redirect()->to($reviewUrl)->withErrors(['review' => 'Vous avez déjà publié un avis pour ce médecin.']);
        }

        Review::create([
            'doctor_id' => $doctor->id,
            'patient_id' => $request->user()->id,
            'rating' => (int) $data['rating'],
            'comment' => $data['comment'],
        ]);

        return redirect()->to($reviewUrl)->with('status', 'Merci, votre avis a bien été publié.');
    }
}
