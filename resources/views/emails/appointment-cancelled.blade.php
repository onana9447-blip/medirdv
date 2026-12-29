@php
    $patient = $appointment->patient;
    $doctor = $appointment->doctor;
    $dateLabel = $appointment->starts_at->locale('fr')->translatedFormat('l j F Y').' à '.$appointment->starts_at->format('H:i');
    $rebookUrl = route('doctors.index');
    $dashboardUrl = route('patient.dashboard');
    $reasonText = match ($cancelledBy ?? 'doctor') {
        'patient' => 'Votre demande d’annulation a bien été enregistrée. Le créneau a été libéré pour d’autres patients.',
        'admin' => 'L’équipe MediRendezVous a annulé ce rendez-vous. Le créneau a été libéré et vous pouvez en choisir un nouveau à tout moment.',
        default => 'Le médecin n’est pas en mesure d’assurer ce créneau. Le rendez-vous a été annulé et vous pouvez choisir un nouveau créneau à tout moment.',
    };
@endphp
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Votre rendez-vous a été annulé — MediRendezVous</title>
</head>
<body style="margin:0;padding:0;background-color:#F4EEE2;font-family:Arial,Helvetica,sans-serif;color:#131D31;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F4EEE2;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;background-color:#FFFFFF;border-radius:20px;overflow:hidden;border:1px solid #E4DACA;">
                    <tr>
                        <td style="background-color:#0A1120;padding:26px 30px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="font-size:20px;font-weight:bold;color:#F4EEE2;letter-spacing:-0.3px;">
                                        <span style="display:inline-block;width:26px;height:26px;line-height:26px;text-align:center;background-color:#2563EB;color:#FFFFFF;border-radius:7px;font-size:16px;vertical-align:middle;margin-right:8px;">+</span>MediRendezVous
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top:18px;">
                                        <span style="display:inline-block;padding:5px 12px;border-radius:999px;background-color:#FCECEC;color:#B3261E;font-size:12px;font-weight:bold;letter-spacing:0.4px;">RENDEZ-VOUS ANNULÉ</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px;">
                            <h1 style="margin:0 0 14px;font-size:24px;line-height:1.25;color:#0F172A;">Bonjour {{ $patient->name }},</h1>
                            <p style="margin:0 0 22px;font-size:15px;line-height:1.65;color:#3B465C;">
                                Votre rendez-vous avec <strong style="color:#0F172A;">{{ $doctor->user->name }}</strong> ({{ $doctor->specialty->name }}) a été annulé. {{ $reasonText }}
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F7F2E8;border:1px solid #E4DACA;border-radius:14px;margin-bottom:24px;">
                                <tr>
                                    <td style="padding:18px 20px 6px;">
                                        <p style="margin:0 0 2px;font-size:11px;font-weight:bold;letter-spacing:0.8px;text-transform:uppercase;color:#7A8497;">Rendez-vous concerné</p>
                                        <p style="margin:0 0 14px;font-size:16px;font-weight:bold;color:#0F172A;">{{ ucfirst($dateLabel) }}</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:0 20px 14px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td width="50%" valign="top" style="padding-right:10px;">
                                                    <p style="margin:0 0 2px;font-size:11px;font-weight:bold;letter-spacing:0.8px;text-transform:uppercase;color:#7A8497;">Médecin</p>
                                                    <p style="margin:0 0 12px;font-size:14px;color:#0F172A;">{{ $doctor->user->name }}<br><span style="color:#5B667A;font-size:13px;">{{ $doctor->specialty->name }}</span></p>
                                                </td>
                                                <td width="50%" valign="top" style="padding-left:10px;">
                                                    <p style="margin:0 0 2px;font-size:11px;font-weight:bold;letter-spacing:0.8px;text-transform:uppercase;color:#7A8497;">Lieu</p>
                                                    <p style="margin:0 0 12px;font-size:14px;color:#0F172A;">{{ $doctor->clinic_address }}</p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2">
                                                    <p style="margin:0 0 2px;font-size:11px;font-weight:bold;letter-spacing:0.8px;text-transform:uppercase;color:#7A8497;">Motif initial</p>
                                                    <p style="margin:0;font-size:14px;color:#0F172A;">{{ $appointment->reason ?: 'Non précisé' }}</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            @if($appointment->payment_status === 'paid')
                                <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#3B465C;">
                                    Un paiement en ligne a été enregistré pour ce rendez-vous. Pour le remboursement, contactez le cabinet ou notre équipe depuis votre espace patient.
                                </p>
                            @endif

                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 18px;">
                                <tr>
                                    <td style="background-color:#2563EB;border-radius:11px;">
                                        <a href="{{ $rebookUrl }}" style="display:inline-block;padding:13px 24px;font-size:14px;font-weight:bold;color:#FFFFFF;text-decoration:none;">Prendre un nouveau rendez-vous</a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 18px;font-size:13px;line-height:1.6;color:#5B667A;">
                                Vous pouvez aussi consulter l’historique de vos rendez-vous depuis votre
                                <a href="{{ $dashboardUrl }}" style="color:#2563EB;font-weight:bold;text-decoration:underline;">espace patient</a>.
                            </p>

                            <p style="margin:0;font-size:13px;line-height:1.6;color:#5B667A;">
                                En cas d’urgence médicale, contactez immédiatement le SAMU au 141 ou rendez-vous aux urgences les plus proches.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#F7F2E8;border-top:1px solid #E4DACA;padding:18px 30px;">
                            <p style="margin:0 0 4px;font-size:12px;line-height:1.5;color:#5B667A;">Email automatique envoyé par MediRendezVous — merci de ne pas répondre à ce message.</p>
                            <p style="margin:0;font-size:12px;line-height:1.5;color:#7A8497;"><a href="{{ route('home') }}" style="color:#2563EB;text-decoration:none;">{{ parse_url(route('home'), PHP_URL_HOST) }}</a></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
