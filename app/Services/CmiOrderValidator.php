<?php

namespace App\Services;

use App\Models\Appointment;
use CMI\Laravel\Contracts\ValidatesOrder;
use CMI\Standard\CallbackResult;
use CMI\Standard\OrderCheck;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CmiOrderValidator implements ValidatesOrder
{
    public function validate(CallbackResult $result): OrderCheck
    {
        return DB::transaction(function () use ($result): OrderCheck {
            $oid = $result->orderId();
            $orderData = $result->orderData;

            if (!$result->verified || !$result->success || $orderData === null || !is_string($oid) || $oid === '') {
                return OrderCheck::Refused;
            }

            $appointment = Appointment::with('doctor')
                ->where('payment_reference', $oid)
                ->lockForUpdate()
                ->first();

            if ($appointment === null || $appointment->status !== 'confirmed') {
                Log::warning('CMI : commande inconnue ou rendez-vous non confirmé.', ['oid' => $oid]);

                return OrderCheck::Refused;
            }

            $expectedFee = (float) $appointment->doctor->consultation_fee;
            if (!$orderData->amountEquals($expectedFee)) {
                Log::warning('CMI : montant reçu différent du tarif attendu.', [
                    'appointment_id' => $appointment->id,
                    'oid' => $oid,
                    'received' => $orderData->amount,
                    'expected' => $expectedFee,
                ]);

                return OrderCheck::Refused;
            }

            if ($orderData->currency !== null && $orderData->currency !== '' && !in_array($orderData->currency, ['504', 'MAD'], true)) {
                Log::warning('CMI : devise inattendue.', [
                    'appointment_id' => $appointment->id,
                    'oid' => $oid,
                    'currency' => $orderData->currency,
                ]);

                return OrderCheck::Refused;
            }

            if ($appointment->payment_status === 'paid') {
                return OrderCheck::AlreadyPaid;
            }

            if ($appointment->payment_status !== 'unpaid') {
                return OrderCheck::Refused;
            }

            $appointment->update([
                'payment_status' => 'paid',
                'payment_method' => 'card',
                'paid_at' => now(),
            ]);

            Log::info('CMI : paiement accepté.', [
                'appointment_id' => $appointment->id,
                'oid' => $oid,
                'trans_id' => $orderData->transactionId,
                'auth_code' => $orderData->authCode,
                'amount' => $orderData->amount,
                'card_brand' => $orderData->cardBrand,
            ]);

            return OrderCheck::Accepted;
        });
    }
}
