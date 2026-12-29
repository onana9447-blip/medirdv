<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use CMI\Laravel\Facades\CMI;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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

        return view('patient.payment', [
            'appointment' => $appointment,
            'cmiConfigured' => self::cmiConfigured(),
            'demoMode' => !self::cmiConfigured() && (bool) config('payment.demo_mode', false),
        ]);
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

        if (self::cmiConfigured()) {
            return $this->redirectToCmi($appointment);
        }

        if (!config('payment.demo_mode', false)) {
            return back()
                ->withErrors(['method' => 'Le paiement en ligne par carte bancaire n’est pas encore activé. Choisissez « À régler à la clinique » pour régler votre consultation au cabinet.'])
                ->withInput();
        }

        return $this->simulateCardPayment($request, $appointment);
    }

    public function return(Request $request)
    {
        $oid = (string) $request->query('oid', '');
        $statut = (string) $request->query('statut', '');

        if ($oid === '') {
            return redirect()->route('patient.dashboard')->with('status', 'Retour de paiement incomplet : vérifiez l’état de votre rendez-vous.');
        }

        $appointment = Appointment::where('payment_reference', $oid)->first();

        if ($appointment === null) {
            return redirect()->route('patient.dashboard')->with('status', 'Transaction introuvable. Si un montant a été débité, contactez le secrétariat du cabinet.');
        }

        $user = $request->user();
        if ($user === null) {
            return redirect()->route('login');
        }
        abort_unless($user->id === $appointment->patient_id, 403);

        if ($statut === 'ok') {
            if ($appointment->payment_status === 'paid') {
                return redirect()->route('patient.dashboard')->with('status', 'Paiement accepté : votre consultation est réglée par carte bancaire. Votre rendez-vous est confirmé.');
            }

            return redirect()->route('patient.dashboard')->with('status', 'Votre paiement est en cours de confirmation auprès du CMI. Actualisez votre espace dans quelques instants.');
        }

        return redirect()->route('patient.dashboard')->with('status', 'Paiement non abouti : aucun montant n’a été débité. Vous pouvez réessayer depuis le bouton « Payer ».');
    }

    public static function cmiConfigured(): bool
    {
        return filled(config('cmi.client_id')) && filled(config('cmi.store_key'));
    }

    private function redirectToCmi(Appointment $appointment)
    {
        $appointment->loadMissing(['doctor.user', 'doctor.specialty', 'patient']);

        $fee = (float) $appointment->doctor->consultation_fee;
        $oid = 'MRDV-'.$appointment->id.'-'.strtoupper(Str::random(10));

        $appointment->update([
            'payment_method' => 'card',
            'payment_status' => 'unpaid',
            'payment_reference' => $oid,
            'paid_at' => null,
        ]);

        try {
            $params = CMI::paymentParams([
                'oid' => $oid,
                'amount' => number_format($fee, 2, '.', ''),
                'email' => $appointment->patient->email,
                'BillToName' => $appointment->patient->name,
                'tel' => $appointment->patient->phone ?: null,
                'description' => Str::limit('Consultation '.$appointment->doctor->specialty->name, 120, ''),
                'AutoRedirect' => true,
                'sessiontimeout' => 900,
            ]);
            $gatewayUrl = CMI::gateway()->getGatewayUrl();
        } catch (\Throwable $e) {
            Log::error('CMI : impossible de préparer le paiement : '.$e->getMessage(), ['appointment_id' => $appointment->id]);

            return back()
                ->withErrors(['method' => 'Le paiement sécurisé CMI est momentanément indisponible. Veuillez réessayer ou régler votre consultation au cabinet.'])
                ->withInput();
        }

        return response()->view('patient.payment-redirect', [
            'appointment' => $appointment,
            'gatewayUrl' => $gatewayUrl,
            'params' => $params,
            'fee' => number_format($fee, 0, ',', ' '),
        ], 200, [
            'Cache-Control' => 'no-store, private',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }

    private function simulateCardPayment(Request $request, Appointment $appointment)
    {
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

        // Mode démonstration : aucune donnée bancaire n'est enregistrée, seuls le statut et une référence de test le sont.
        $appointment->update([
            'payment_status' => 'paid',
            'payment_method' => 'card',
            'payment_reference' => 'PAI-'.strtoupper(Str::random(10)),
            'paid_at' => now(),
        ]);

        return redirect()->route('patient.dashboard')->with('status', 'Paiement accepté (mode démonstration) : votre rendez-vous est réglé.');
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
