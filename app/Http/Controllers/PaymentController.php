<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function show(Request $request, Appointment $appointment)
    {
        abort_unless($appointment->patient_id === $request->user()->id, 403);
        $appointment->load(['doctor.user', 'doctor.specialty']);

        if ($appointment->status !== 'confirmed') {
            return redirect()->route('patient.dashboard')->with('status', 'Le paiement en ligne est disponible uniquement pour les rendez-vous confirmés.');
        }
        if ($appointment->payment_status === 'paid') {
            return redirect()->route('patient.dashboard')->with('status', 'Ce rendez-vous a déjà été réglé.');
        }

        return view('patient.payment', compact('appointment'));
    }

    public function store(Request $request, Appointment $appointment)
    {
        abort_unless($appointment->patient_id === $request->user()->id, 403);
        if ($appointment->status !== 'confirmed') {
            return redirect()->route('patient.dashboard')->with('status', 'Le paiement en ligne est disponible uniquement pour les rendez-vous confirmés.');
        }
        if ($appointment->payment_status === 'paid') {
            return redirect()->route('patient.dashboard')->with('status', 'Ce rendez-vous a déjà été réglé.');
        }

        $data = $request->validate([
            'method' => ['required', 'in:card,clinic'],
        ], [], ['method' => 'moyen de paiement']);

        if ($data['method'] === 'clinic') {
            $appointment->update([
                'payment_method' => 'clinic',
                'payment_status' => 'unpaid',
                'payment_reference' => null,
                'paid_at' => null,
            ]);

            return redirect()->route('patient.dashboard')->with('status', 'Paiement noté : le règlement se fera directement à la clinique.');
        }

        $request->merge([
            'card_number' => preg_replace('/[\s-]+/', '', (string) $request->input('card_number')),
        ]);

        $request->validate([
            'card_holder' => ['required', 'string', 'min:2', 'max:100'],
            'card_number' => ['required', 'digits_between:13,19', 'regex:/^[0-9]+$/'],
            'card_expiry' => ['required', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],
            'card_cvv' => ['required', 'digits_between:3,4'],
        ], [
            'card_number.digits_between' => 'Le numéro de carte doit contenir entre 13 et 19 chiffres.',
            'card_number.regex' => 'Le numéro de carte ne doit contenir que des chiffres.',
            'card_expiry.regex' => 'La date d’expiration doit être au format MM/AA.',
            'card_cvv.digits_between' => 'Le code de sécurité doit contenir 3 ou 4 chiffres.',
        ], [
            'card_holder' => 'titulaire de la carte',
            'card_number' => 'numéro de carte',
            'card_expiry' => 'date d’expiration',
            'card_cvv' => 'code de sécurité',
        ]);

        $number = $request->input('card_number');
        if (!self::passesLuhn($number)) {
            return back()->withErrors(['card_number' => 'Le numéro de carte saisi est invalide.'])->withInput($request->except(['card_number', 'card_cvv']));
        }

        [$month, $year] = array_map('intval', explode('/', $request->input('card_expiry')));
        if (now()->greaterThan(\Carbon\Carbon::create(2000 + $year, $month, 1)->endOfMonth())) {
            return back()->withErrors(['card_expiry' => 'Cette carte est expirée.'])->withInput($request->except(['card_number', 'card_cvv']));
        }

        // Aucune donnée bancaire n'est enregistrée : seuls le statut et une référence de démonstration le sont.
        $appointment->update([
            'payment_status' => 'paid',
            'payment_method' => 'card',
            'payment_reference' => 'PAI-'.strtoupper(Str::random(10)),
            'paid_at' => now(),
        ]);

        return redirect()->route('patient.dashboard')->with('status', 'Paiement accepté (démonstration) : votre rendez-vous est réglé.');
    }

    private static function passesLuhn(string $number): bool
    {
        $sum = 0;
        $double = false;
        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $digit = (int) $number[$i];
            if ($double) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }
            $sum += $digit;
            $double = !$double;
        }

        return $sum % 10 === 0;
    }
}
