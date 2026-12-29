@php
    $patient = $appointment->patient;
    $doctor = $appointment->doctor;
    $dateLabel = $appointment->starts_at->locale('fr')->translatedFormat('l j F Y').' à '.$appointment->starts_at->format('H:i');
    $fee = number_format((float) $doctor->consultation_fee, 0, ',', ' ');
    if ($appointment->payment_status === 'paid') {
        $paymentLabel = 'Payé en ligne';
    } elseif ($appointment->payment_method === 'clinic') {
        $paymentLabel = 'À régler à la clinique le jour du rendez-vous';
    } else {
        $paymentLabel = 'Non payé — réglez en ligne ou sur place';
    }
@endphp
Bonjour {{ $patient->name }},

Bonne nouvelle : votre rendez-vous avec {{ $doctor->user->name }} ({{ $doctor->specialty->name }}) est bien confirmé.

Récapitulatif :
- Date et heure : {{ ucfirst($dateLabel) }}
- Médecin : {{ $doctor->user->name }} ({{ $doctor->specialty->name }})
- Lieu : {{ $doctor->clinic_address }}
- Tarif : {{ $fee }} MAD
- Paiement : {{ $paymentLabel }}
- Motif : {{ $appointment->reason ?: 'Non précisé' }}

Voir mon rendez-vous : {{ route('patient.dashboard') }}
@if($appointment->payment_status !== 'paid')
Payer en ligne : {{ route('patient.appointments.payment.show', $appointment) }}
@endif

Merci de vous présenter quelques minutes avant l’heure du rendez-vous.

—
MediRendezVous
{{ route('home') }}
Email automatique — merci de ne pas répondre à ce message.
