<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Models\User;
use CMI\Laravel\Facades\CMI;
use CMI\Standard\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmiPaymentTest extends TestCase
{
    use RefreshDatabase;

    private const CLIENT_ID = '600012345';
    private const STORE_KEY = '0123456789abcdef0123456789abcdef';

    private User $patient;
    private Doctor $doctor;
    private Appointment $appointment;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'cmi.environment' => 'test',
            'cmi.client_id' => null,
            'cmi.store_key' => null,
            'cmi.gateway_url' => null,
            'payment.demo_mode' => false,
        ]);
        CMI::flush();

        $this->patient = User::factory()->create([
            'name' => 'Salma Bennani',
            'email' => 'salma@example.test',
            'phone' => '0612345678',
            'role' => 'patient',
        ]);
        $doctorUser = User::factory()->create(['name' => 'Dr Youssef El Amrani', 'role' => 'doctor']);
        $specialty = Specialty::create(['name' => 'Médecine générale', 'slug' => 'medecine-generale', 'is_active' => true]);
        $this->doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'specialty_id' => $specialty->id,
            'clinic_address' => '12 rue Hassan II, Casablanca',
            'consultation_fee' => 300,
            'experience_years' => 10,
            'is_active' => true,
        ]);
        $this->appointment = Appointment::create([
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'starts_at' => now()->addDays(3)->setTime(10, 0),
            'ends_at' => now()->addDays(3)->setTime(10, 30),
            'reason' => 'Consultation de contrôle',
            'status' => 'confirmed',
        ]);
    }

    private function configureCmi(): void
    {
        config([
            'app.url' => 'https://medirdv.test',
            'cmi.client_id' => self::CLIENT_ID,
            'cmi.store_key' => self::STORE_KEY,
            'payment.demo_mode' => false,
        ]);
        CMI::flush();
    }

    private function signedCallback(array $overrides = []): array
    {
        $fields = array_merge([
            'clientid' => self::CLIENT_ID,
            'oid' => $this->appointment->payment_reference,
            'amount' => '300.00',
            'currency' => '504',
            'ProcReturnCode' => '00',
            'Response' => 'Approved',
            'TransId' => '2026122900001',
            'AuthCode' => '654321',
            'mdStatus' => '1',
            'EXTRA.TRXDATE' => '2026-12-29 10:15:00',
        ], $overrides);

        $fields['HASH'] = Hash::forCallback($fields, self::STORE_KEY);

        return $fields;
    }

    private function postCallback(array $fields)
    {
        return $this->call('POST', '/cmi/callback', [], [], [], [
            'CONTENT_TYPE' => 'application/x-www-form-urlencoded',
        ], http_build_query($fields));
    }

    private function extractGatewayFields(string $html): array
    {
        if (!preg_match('/<form[^>]*data-gateway-form[^>]*>(.*?)<\/form>/s', $html, $form)) {
            return [];
        }
        preg_match_all('/<input type="hidden" name="([^"]+)" value="([^"]*)"/', $form[1], $matches, PREG_SET_ORDER);
        $fields = [];
        foreach ($matches as $match) {
            $fields[html_entity_decode($match[1], ENT_QUOTES, 'UTF-8')] = html_entity_decode($match[2], ENT_QUOTES, 'UTF-8');
        }

        return $fields;
    }

    public function test_card_payment_is_disabled_when_cmi_and_demo_are_not_configured(): void
    {
        $this->actingAs($this->patient)
            ->get(route('patient.appointments.payment.show', $this->appointment))
            ->assertOk()
            ->assertSee('Paiement en ligne bientôt disponible')
            ->assertDontSee('name="card_number"', false);

        $this->actingAs($this->patient)
            ->from(route('patient.appointments.payment.show', $this->appointment))
            ->post(route('patient.appointments.payment.store', $this->appointment), ['method' => 'card'])
            ->assertRedirect(route('patient.appointments.payment.show', $this->appointment))
            ->assertSessionHasErrors('method');

        $this->assertSame('unpaid', $this->appointment->fresh()->payment_status);
    }

    public function test_demo_mode_still_accepts_the_local_test_card(): void
    {
        config(['payment.demo_mode' => true]);

        $this->actingAs($this->patient)
            ->get(route('patient.appointments.payment.show', $this->appointment))
            ->assertOk()
            ->assertSee('Mode démonstration')
            ->assertSee('name="card_number"', false);

        $this->actingAs($this->patient)
            ->post(route('patient.appointments.payment.store', $this->appointment), [
                'method' => 'card',
                'card_holder' => 'Salma Bennani',
                'card_number' => '4242 4242 4242 4242',
                'card_expiry' => '12/30',
                'card_cvv' => '123',
            ])
            ->assertRedirect(route('patient.dashboard'))
            ->assertSessionHas('status', fn ($message) => str_contains($message, 'démonstration'));

        $appointment = $this->appointment->fresh();
        $this->assertSame('paid', $appointment->payment_status);
        $this->assertSame('card', $appointment->payment_method);
        $this->assertStringStartsWith('PAI-', $appointment->payment_reference);
        $this->assertNotNull($appointment->paid_at);
    }

    public function test_clinic_payment_marks_appointment_as_payable_on_site(): void
    {
        $this->configureCmi();

        $this->actingAs($this->patient)
            ->post(route('patient.appointments.payment.store', $this->appointment), ['method' => 'clinic'])
            ->assertRedirect(route('patient.dashboard'));

        $appointment = $this->appointment->fresh();
        $this->assertSame('clinic', $appointment->payment_method);
        $this->assertSame('unpaid', $appointment->payment_status);
        $this->assertNull($appointment->paid_at);
    }

    public function test_cmi_payment_redirects_to_the_signed_gateway_form(): void
    {
        $this->configureCmi();

        $this->actingAs($this->patient)
            ->get(route('patient.appointments.payment.show', $this->appointment))
            ->assertOk()
            ->assertSee('Carte bancaire — CMI')
            ->assertDontSee('name="card_number"', false);

        $response = $this->actingAs($this->patient)
            ->post(route('patient.appointments.payment.store', $this->appointment), ['method' => 'card']);

        $response->assertOk()->assertViewIs('patient.payment-redirect');
        $response->assertSee('https://testpayment.cmi.co.ma/fim/est3Dgate', false);

        $appointment = $this->appointment->fresh();
        $this->assertSame('card', $appointment->payment_method);
        $this->assertSame('unpaid', $appointment->payment_status);
        $this->assertStringStartsWith('MRDV-'.$appointment->id.'-', $appointment->payment_reference);

        $fields = $this->extractGatewayFields($response->getContent());
        $this->assertNotEmpty($fields);
        $this->assertSame($appointment->payment_reference, $fields['oid']);
        $this->assertSame('300.00', $fields['amount']);
        $this->assertSame('504', $fields['currency']);
        $this->assertSame(self::CLIENT_ID, $fields['clientId']);
        $this->assertSame('3d_pay_hosting', $fields['storetype']);
        $this->assertSame('PreAuth', $fields['trantype']);
        $this->assertSame('https://medirdv.test/cmi/callback', $fields['callbackUrl']);
        $this->assertStringContainsString('/cmi/ok', $fields['okUrl']);
        $this->assertStringContainsString('/cmi/fail', $fields['failUrl']);
        $this->assertSame(Hash::forRequest($fields, self::STORE_KEY), $fields['hash']);
    }

    public function test_valid_signed_callback_marks_appointment_paid_and_answers_post_auth(): void
    {
        $this->configureCmi();
        $oid = 'MRDV-'.$this->appointment->id.'-TESTCALLBACK1';
        $this->appointment->update(['payment_method' => 'card', 'payment_reference' => $oid]);

        $response = $this->postCallback($this->signedCallback(['oid' => $oid]));

        $response->assertOk();
        $this->assertSame('ACTION=POSTAUTH', $response->getContent());

        $appointment = $this->appointment->fresh();
        $this->assertSame('paid', $appointment->payment_status);
        $this->assertSame('card', $appointment->payment_method);
        $this->assertNotNull($appointment->paid_at);
    }

    public function test_replayed_callback_is_answered_again_without_side_effects(): void
    {
        $this->configureCmi();
        $oid = 'MRDV-'.$this->appointment->id.'-TESTREPLAY01';
        $this->appointment->update(['payment_method' => 'card', 'payment_reference' => $oid]);

        $first = $this->postCallback($this->signedCallback(['oid' => $oid]));
        $paidAt = $this->appointment->fresh()->paid_at;
        $second = $this->postCallback($this->signedCallback(['oid' => $oid]));

        $this->assertSame('ACTION=POSTAUTH', $first->getContent());
        $this->assertSame('ACTION=POSTAUTH', $second->getContent());
        $this->assertEquals($paidAt, $this->appointment->fresh()->paid_at);
    }

    public function test_callback_with_wrong_amount_is_refused_and_not_captured(): void
    {
        $this->configureCmi();
        $oid = 'MRDV-'.$this->appointment->id.'-TESTAMOUNT1';
        $this->appointment->update(['payment_method' => 'card', 'payment_reference' => $oid]);

        $response = $this->postCallback($this->signedCallback(['oid' => $oid, 'amount' => '150.00']));

        $response->assertOk();
        $this->assertSame('FAILURE', $response->getContent());
        $this->assertSame('unpaid', $this->appointment->fresh()->payment_status);
    }

    public function test_callback_with_invalid_hash_is_refused(): void
    {
        $this->configureCmi();
        $oid = 'MRDV-'.$this->appointment->id.'-TESTBADHASH1';
        $this->appointment->update(['payment_method' => 'card', 'payment_reference' => $oid]);

        $fields = $this->signedCallback(['oid' => $oid]);
        $fields['amount'] = '1.00';

        $response = $this->postCallback($fields);

        $response->assertOk();
        $this->assertSame('FAILURE', $response->getContent());
        $this->assertSame('unpaid', $this->appointment->fresh()->payment_status);
    }

    public function test_declined_callback_is_acknowledged_and_leaves_appointment_unpaid(): void
    {
        $this->configureCmi();
        $oid = 'MRDV-'.$this->appointment->id.'-TESTDECLINE1';
        $this->appointment->update(['payment_method' => 'card', 'payment_reference' => $oid]);

        $response = $this->postCallback($this->signedCallback([
            'oid' => $oid,
            'ProcReturnCode' => '05',
            'Response' => 'Declined',
            'ErrMsg' => 'Refusé par la banque',
        ]));

        $response->assertOk();
        $this->assertSame('APPROVED', $response->getContent());
        $this->assertSame('unpaid', $this->appointment->fresh()->payment_status);
    }

    public function test_signed_browser_return_records_payment_when_callback_cannot_reach_the_site(): void
    {
        $this->configureCmi();
        $oid = 'MRDV-'.$this->appointment->id.'-TESTRETURN01';
        $this->appointment->update(['payment_method' => 'card', 'payment_reference' => $oid]);

        $return = $this->call('POST', '/cmi/ok', [], [], [], [
            'CONTENT_TYPE' => 'application/x-www-form-urlencoded',
        ], http_build_query($this->signedCallback(['oid' => $oid])));

        $this->assertSame(303, $return->getStatusCode());
        $location = (string) $return->headers->get('Location');
        $this->assertStringContainsString('/patient/paiement/retour?statut=ok', $location);
        $this->assertStringContainsString('oid='.$oid, $location);
        $this->assertSame('paid', $this->appointment->fresh()->payment_status);

        $this->actingAs($this->patient)
            ->get('/patient/paiement/retour?statut=ok&oid='.$oid)
            ->assertRedirect(route('patient.dashboard'))
            ->assertSessionHas('status', fn ($message) => str_contains($message, 'Paiement accepté'));
    }

    public function test_return_page_never_marks_payment_paid_from_query_string_alone(): void
    {
        $this->configureCmi();
        $oid = 'MRDV-'.$this->appointment->id.'-TESTFAKE0001';
        $this->appointment->update(['payment_method' => 'card', 'payment_reference' => $oid]);

        $this->actingAs($this->patient)
            ->get('/patient/paiement/retour?statut=ok&oid='.$oid)
            ->assertRedirect(route('patient.dashboard'))
            ->assertSessionHas('status', fn ($message) => str_contains($message, 'en cours de confirmation'));

        $this->assertSame('unpaid', $this->appointment->fresh()->payment_status);
    }

    public function test_failed_return_redirects_with_truthful_message(): void
    {
        $this->configureCmi();
        $oid = 'MRDV-'.$this->appointment->id.'-TESTFAILED01';
        $this->appointment->update(['payment_method' => 'card', 'payment_reference' => $oid]);

        $this->actingAs($this->patient)
            ->get('/patient/paiement/retour?statut=echec&oid='.$oid)
            ->assertRedirect(route('patient.dashboard'))
            ->assertSessionHas('status', fn ($message) => str_contains($message, 'Paiement non abouti'));

        $this->assertSame('unpaid', $this->appointment->fresh()->payment_status);
    }

    public function test_return_page_rejects_another_patient(): void
    {
        $this->configureCmi();
        $oid = 'MRDV-'.$this->appointment->id.'-TESTOTHER001';
        $this->appointment->update(['payment_method' => 'card', 'payment_reference' => $oid]);

        $other = User::factory()->create(['role' => 'patient']);

        $this->actingAs($other)
            ->get('/patient/paiement/retour?statut=ok&oid='.$oid)
            ->assertForbidden();
    }

    public function test_admin_can_view_payment_settings_but_patient_cannot(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.payment.edit'))
            ->assertOk()
            ->assertSee('Compte marchand CMI')
            ->assertSee('Non configuré')
            ->assertSee(route('cmi.callback'));

        $this->actingAs($this->patient)
            ->get(route('admin.payment.edit'))
            ->assertForbidden();
    }

    public function test_admin_production_settings_require_https_public_url(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        config(['app.url' => 'http://medirdv.test']);

        $envBefore = file_get_contents(base_path('.env'));

        $this->actingAs($admin)
            ->from(route('admin.payment.edit'))
            ->post(route('admin.payment.update'), [
                'environment' => 'production',
                'client_id' => self::CLIENT_ID,
                'store_key' => self::STORE_KEY,
            ])
            ->assertRedirect(route('admin.payment.edit'))
            ->assertSessionHasErrors('environment');

        $this->assertSame($envBefore, file_get_contents(base_path('.env')));
    }
}
