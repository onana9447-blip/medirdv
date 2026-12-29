<?php

namespace App\Providers;

use App\Services\CmiOrderValidator;
use CMI\Laravel\Events\CustomerReturned;
use CMI\Standard\OrderCheck;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (str_starts_with(strtolower((string) config('app.url')), 'https://')) {
            URL::forceScheme('https');
        }

        // Filet de sécurité : si le callback serveur CMI n'a pas pu joindre le site
        // (développement local, pare-feu), un retour navigateur signé et approuvé suffit à enregistrer le paiement.
        Event::listen(CustomerReturned::class, function (CustomerReturned $event): void {
            if (!$event->ok || !$event->result->verified || !$event->result->success) {
                return;
            }

            try {
                $check = app(CmiOrderValidator::class)->validate($event->result);
                if ($check === OrderCheck::Accepted) {
                    Log::info('CMI : paiement enregistré via le retour navigateur (repli sans callback).', [
                        'oid' => $event->result->orderId(),
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('CMI : échec de l’enregistrement via le retour navigateur : '.$e->getMessage());
            }
        });
    }
}
