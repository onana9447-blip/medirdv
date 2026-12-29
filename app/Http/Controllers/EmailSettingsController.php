<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailSettingsController extends Controller
{
    public function edit()
    {
        return view('admin.email', ['settings' => $this->currentSettings()]);
    }

    public function update(Request $request)
    {
        $current = $this->currentSettings();
        $data = $request->validate([
            'gmail_address' => ['required', 'email', 'max:190', 'regex:/@(gmail|googlemail)\.com$/i'],
            'app_password' => [$current['has_password'] ? 'nullable' : 'required', 'string', 'max:100'],
            'from_name' => ['nullable', 'string', 'max:80'],
        ], [
            'gmail_address.regex' => 'Utilisez une adresse Gmail se terminant par @gmail.com.',
            'gmail_address.required' => 'L’adresse Gmail expéditrice est obligatoire.',
            'app_password.required' => 'Le mot de passe d’application Gmail est obligatoire.',
        ], [
            'gmail_address' => 'adresse Gmail',
            'app_password' => 'mot de passe d’application',
            'from_name' => 'nom de l’expéditeur',
        ]);

        $appPassword = preg_replace('/\s+/', '', (string) ($data['app_password'] ?? ''));
        if ($appPassword !== '') {
            if (!preg_match('/^[A-Za-z0-9]{16}$/', $appPassword)) {
                return back()->withErrors(['app_password' => 'Le mot de passe d’application Gmail doit contenir exactement 16 lettres ou chiffres (sans espaces).'])->withInput($request->except('app_password'));
            }
        } elseif (!$current['has_password']) {
            return back()->withErrors(['app_password' => 'Le mot de passe d’application Gmail est obligatoire.'])->withInput($request->except('app_password'));
        }

        $values = [
            'MAIL_MAILER' => 'smtp',
            'MAIL_SCHEME' => 'null',
            'MAIL_HOST' => 'smtp.gmail.com',
            'MAIL_PORT' => '587',
            'MAIL_USERNAME' => $data['gmail_address'],
            'MAIL_FROM_ADDRESS' => $data['gmail_address'],
            'MAIL_FROM_NAME' => '"'.str_replace(['\\', '"'], ['\\\\', '\\"'], $data['from_name'] ?: 'MediRendezVous').'"',
        ];
        if ($appPassword !== '') {
            $values['MAIL_PASSWORD'] = $appPassword;
        }

        try {
            $this->writeEnv($values);
            Artisan::call('config:clear');
        } catch (\Throwable $e) {
            Log::warning('Échec de l’enregistrement des paramètres email : '.$e->getMessage());
            return back()->withErrors(['gmail_address' => 'Impossible d’enregistrer les paramètres : '.$e->getMessage()])->withInput($request->except('app_password'));
        }

        return redirect()->route('admin.email.edit')->with('status', 'Paramètres Gmail enregistrés. Envoyez un email de test pour vérifier que tout fonctionne.');
    }

    public function test(Request $request)
    {
        $data = $request->validate([
            'test_email' => ['required', 'email', 'max:190'],
        ], [], ['test_email' => 'adresse de test']);

        if (config('mail.default') !== 'smtp' || !config('mail.mailers.smtp.username') || !config('mail.mailers.smtp.password')) {
            return back()->withErrors(['test_email' => 'Configurez d’abord le compte Gmail (adresse + mot de passe d’application) puis enregistrez.'])->withInput();
        }

        config([
            'mail.mailers.smtp.timeout' => 20,
        ]);

        try {
            Mail::raw(
                "Bonjour,\n\nCeci est un email de test envoyé depuis MediRendezVous.\nSi vous lisez ce message dans votre boîte Gmail, l’envoi des emails de confirmation fonctionne correctement.\n\n— MediRendezVous",
                function ($message) use ($data) {
                    $message->to($data['test_email'])->subject('Test email — MediRendezVous');
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Échec de l’email de test : '.$e->getMessage());
            return back()->withErrors(['test_email' => 'Envoi impossible : '.$e->getMessage().' Vérifiez l’adresse Gmail et le mot de passe d’application (16 caractères, validation en deux étapes activée).'])->withInput();
        }

        return back()->with('status', 'Email de test envoyé à '.$data['test_email'].'. Vérifiez la boîte de réception (et les spams).');
    }

    private function currentSettings(): array
    {
        return [
            'mailer' => config('mail.default'),
            'host' => config('mail.mailers.smtp.host'),
            'port' => config('mail.mailers.smtp.port'),
            'username' => config('mail.mailers.smtp.username'),
            'has_password' => filled(config('mail.mailers.smtp.password')),
            'from_name' => config('mail.from.name'),
            'gmail_configured' => config('mail.default') === 'smtp' && filled(config('mail.mailers.smtp.username')) && filled(config('mail.mailers.smtp.password')),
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
