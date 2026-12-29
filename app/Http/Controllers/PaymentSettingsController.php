<?php

namespace App\Http\Controllers;

use CMI\Laravel\CmiManager;
use CMI\Laravel\Facades\CMI;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentSettingsController extends Controller
{
    public function edit()
    {
        return view('admin.payment', ['settings' => $this->currentSettings()]);
    }

    public function update(Request $request)
    {
        $current = $this->currentSettings();

        $data = $request->validate([
            'environment' => ['required', 'in:test,production'],
            'client_id' => ['nullable', 'string', 'max:40', 'regex:/^[A-Za-z0-9]*$/'],
            'store_key' => ['nullable', 'string', 'min:16', 'max:300', 'regex:/^\S+$/'],
            'demo_mode' => ['nullable', 'boolean'],
        ], [
            'environment.required' => 'Choisissez l’environnement CMI (test ou production).',
            'environment.in' => 'L’environnement CMI doit être « test » ou « production ».',
            'client_id.regex' => 'L’identifiant marchand CMI ne doit contenir que des lettres et des chiffres, sans espaces.',
            'store_key.min' => 'La clé marchande CMI est trop courte (16 caractères minimum).',
            'store_key.regex' => 'La clé marchande CMI ne doit pas contenir d’espaces.',
        ], [
            'environment' => 'environnement CMI',
            'client_id' => 'identifiant marchand',
            'store_key' => 'clé marchande',
            'demo_mode' => 'mode démonstration',
        ]);

        $environment = $data['environment'];
        $clientId = trim((string) ($data['client_id'] ?? ''));
        $newStoreKey = trim((string) ($data['store_key'] ?? ''));

        // Vider l'identifiant marchand désactive CMI et efface la clé associée.
        $storeKey = $clientId === '' ? '' : ($newStoreKey !== '' ? $newStoreKey : $current['store_key']);

        if ($clientId !== '' && $storeKey === '') {
            return back()
                ->withErrors(['store_key' => 'La clé marchande CMI est obligatoire pour activer le paiement par carte.'])
                ->withInput($request->except('store_key'));
        }

        if ($environment === 'production' && $clientId !== '') {
            $appUrl = (string) config('app.url');
            $scheme = strtolower((string) parse_url($appUrl, PHP_URL_SCHEME));
            $host = strtolower((string) parse_url($appUrl, PHP_URL_HOST));
            $localHost = $host === 'localhost' || $host === '127.0.0.1'
                || str_ends_with($host, '.test') || str_ends_with($host, '.local');

            if ($scheme !== 'https' || $localHost) {
                return back()
                    ->withErrors(['environment' => 'En mode production, l’adresse du site (APP_URL) doit être une adresse publique en https:// (pas localhost ni .test) pour que CMI puisse renvoyer le paiement.'])
                    ->withInput($request->except('store_key'));
            }
        }

        $values = [
            'CMI_ENVIRONMENT' => $environment,
            'CMI_CLIENT_ID' => $clientId,
            'CMI_STORE_KEY' => $storeKey === '' ? '' : '"'.str_replace(['\\', '"'], ['\\\\', '\\"'], $storeKey).'"',
            'CMI_CONFIRMATION_MODE' => 'auto',
            'CMI_RETURN_OK_URL' => '"/patient/paiement/retour?statut=ok"',
            'CMI_RETURN_FAIL_URL' => '"/patient/paiement/retour?statut=echec"',
            'PAYMENT_DEMO_MODE' => !empty($data['demo_mode']) ? 'true' : 'false',
        ];

        try {
            $this->writeEnv($values);
            Artisan::call('config:clear');
        } catch (\Throwable $e) {
            Log::warning('Échec de l’enregistrement des paramètres de paiement : '.$e->getMessage());

            return back()
                ->withErrors(['client_id' => 'Impossible d’enregistrer les paramètres : '.$e->getMessage()])
                ->withInput($request->except('store_key'));
        }

        $message = $clientId !== ''
            ? 'Paramètres de paiement enregistrés. Le paiement par carte CMI est activé'.($environment === 'production' ? ' en mode production.' : ' en mode test.')
            : 'Paramètres enregistrés. Le paiement par carte reste désactivé tant que l’identifiant et la clé marchande CMI ne sont pas renseignés.';

        if (!empty($data['demo_mode'])) {
            $message .= ' Mode démonstration activé : une carte de test locale reste proposée si CMI n’est pas configuré.';
        }

        return redirect()->route('admin.payment.edit')->with('status', $message);
    }

    public function test()
    {
        if (!PaymentController::cmiConfigured()) {
            return back()->withErrors(['payment_test' => 'Renseignez d’abord l’identifiant marchand et la clé marchande CMI, puis enregistrez.']);
        }

        try {
            CMI::paymentParams([
                'amount' => '10.00',
                'oid' => 'TEST-'.strtoupper(bin2hex(random_bytes(4))),
                'email' => auth()->user()->email,
                'BillToName' => auth()->user()->name,
            ]);
            $gatewayUrl = CMI::gateway()->getGatewayUrl();
        } catch (\Throwable $e) {
            Log::warning('CMI test configuration : '.$e->getMessage());

            return back()->withErrors(['payment_test' => 'Configuration CMI invalide : '.$e->getMessage()]);
        }

        try {
            $response = Http::timeout(10)->withoutRedirecting()->get($gatewayUrl);
            $reachable = $response->status() < 500;
            $statusText = 'HTTP '.$response->status();
        } catch (\Throwable $e) {
            $reachable = false;
            $statusText = 'injoignable';
        }

        if (!$reachable) {
            return back()->withErrors(['payment_test' => 'La configuration CMI est correcte (formulaire signé généré), mais la page de paiement CMI n’a pas répondu ('.$statusText.'). Vérifiez la connexion réseau du serveur.']);
        }

        return back()->with('status', 'Configuration CMI valide : le formulaire de paiement est signé et la page CMI répond ('.$statusText.'). Vous pouvez passer un paiement de test depuis un compte patient.');
    }

    private function currentSettings(): array
    {
        $environment = strtolower((string) config('cmi.environment', 'test')) === 'production' ? 'production' : 'test';
        $configured = PaymentController::cmiConfigured();

        $gatewayUrl = null;
        if ($configured) {
            try {
                $gatewayUrl = CMI::gateway()->getGatewayUrl();
            } catch (\Throwable $e) {
                $gatewayUrl = null;
            }
        }
        if ($gatewayUrl === null) {
            $gatewayUrl = config('cmi.gateway_url') ?: CmiManager::URLS[$environment]['gateway'];
        }

        return [
            'configured' => $configured,
            'environment' => $environment,
            'client_id' => (string) (config('cmi.client_id') ?? ''),
            'has_store_key' => filled(config('cmi.store_key')),
            'demo_mode' => (bool) config('payment.demo_mode', false),
            'gateway_url' => $gatewayUrl,
            'callback_url' => route('cmi.callback'),
            'return_ok_url' => route('payments.return', ['statut' => 'ok']),
            'return_fail_url' => route('payments.return', ['statut' => 'echec']),
            'is_production' => $environment === 'production',
        ];
    }

    private function writeEnv(array $values): void
    {
        $path = base_path('.env');
        $content = is_file($path) ? (string) file_get_contents($path) : '';
        foreach ($values as $key => $value) {
            $line = $key.'='.$value;
            $pattern = '/^'.preg_quote($key, '/').'=.*$/m';
            if (preg_match($pattern, $content)) {
                $content = preg_replace_callback($pattern, fn () => $line, $content, 1);
            } else {
                $content = rtrim($content, "\r\n")."\n".$line."\n";
            }
        }
        if (@file_put_contents($path, $content, LOCK_EX) === false) {
            throw new \RuntimeException('Le fichier .env n’est pas accessible en écriture.');
        }
    }
}
