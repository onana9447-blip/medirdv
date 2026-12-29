@php
    $patient = $appointment->patient;
    $doctor = $appointment->doctor;
    $dateLabel = $appointment->starts_at->locale('fr')->translatedFormat('l j F Y').' à '.$appointment->starts_at->format('H:i');
    $reasonText = match ($cancelledBy ?? 'doctor') {
        'patient' => 'Votre demande d’annulation a bien été enregistrée. Le créneau a été libéré pour d’autres patients.',
        'admin' => 'L’équipe MediRendezVous a annulé ce rendez-vous. Le créneau a été libéré et vous pouvez en choisir un nouveau à tout moment.',
        default => 'Le médecin n’est pas en mesure d’assurer ce créneau. Le rendez-vous a été annulé et vous pouvez choisir un nouveau créneau à tout moment.',
    };
@endphp
Bonjour {{ $patient->name }},

Votre rendez-vous avec {{ $doctor->user->name }} ({{ $doctor->specialty->name }}) a été annulé.
{{ $reasonText }}

Rendez-vous concerné :
- Date et heure : {{ ucfirst($dateLabel) }}
- Médecin : {{ $doctor->user->name }} ({{ $doctor->specialty->name }})
- Lieu : {{ $doctor->clinic_address }}
- Motif initial : {{ $appointment->reason ?: 'Non précisé' }}
@if($appointment->payment_status === 'paid')
- Paiement : un paiement en ligne a été enregistré — pour le remboursement, contactez le cabinet ou notre équipe depuis votre espace patient.
@endif

Prendre un nouveau rendez-vous : {{ route('doctors.index') }}
Espace patient : {{ route('patient.dashboard') }}

En cas d’urgence médicale, contactez immédiatement le SAMU au 141 ou rendez-vous aux urgences les plus proches.

—
MediRendezVous
{{ route('home') }}
Email automatique — merci de ne pas répondre à ce message.
