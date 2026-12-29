<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Plateforme CMI
    |--------------------------------------------------------------------------
    |
    | "test" utilise la plateforme de test CMI (testpayment.cmi.co.ma),
    | "production" la plateforme réelle (payment.cmi.co.ma).
    |
    */

    'environment' => env('CMI_ENVIRONMENT', 'test'),

    /*
    |--------------------------------------------------------------------------
    | Compte marchand CMI
    |--------------------------------------------------------------------------
    |
    | Identifiant marchand (clientid) et clé marchande remis par le CMI.
    | La clé est un secret : elle reste uniquement dans le fichier .env.
    |
    */

    'client_id' => env('CMI_CLIENT_ID'),

    'store_key' => env('CMI_STORE_KEY'),

    'gateway_url' => env('CMI_GATEWAY_URL'),

    'storetype' => env('CMI_STORETYPE', '3d_pay_hosting'),

    'trantype' => env('CMI_TRANTYPE', 'PreAuth'),

    // "auto" : les paiements approuvés sont capturés immédiatement (ACTION=POSTAUTH).
    'confirmation_mode' => env('CMI_CONFIRMATION_MODE', 'auto'),

    'account_type' => env('CMI_ACCOUNT_TYPE', 'inshore'),

    'callback_url' => env('CMI_CALLBACK_URL'),

    'currency' => env('CMI_CURRENCY', '504'),

    'lang' => env('CMI_LANG', 'fr'),

    // Vérification de la commande avant de répondre au CMI et d'enregistrer le paiement.
    'validate_order' => \App\Services\CmiOrderValidator::class,

    'api' => [
        'url' => env('CMI_API_URL'),
        'username' => env('CMI_API_USERNAME'),
        'password' => env('CMI_API_PASSWORD'),
        'timeout' => (float) env('CMI_API_TIMEOUT', 30),
    ],

    'routes' => [
        'enabled' => true,
        'prefix' => 'cmi',
        'domain' => null,
        'middleware' => [],
    ],

    'return' => [
        'ok_url' => env('CMI_RETURN_OK_URL', '/patient/paiement/retour?statut=ok'),
        'fail_url' => env('CMI_RETURN_FAIL_URL', '/patient/paiement/retour?statut=echec'),
    ],

    'support_get_method' => false,

    'callback_responses' => [
        'success' => env('CMI_SUCCESS_RESPONSE'),
        'declined' => env('CMI_DECLINED_RESPONSE'),
        'failure' => env('CMI_FAILURE_RESPONSE'),
    ],

    'redirect_view' => null,

    'log_channel' => env('CMI_LOG_CHANNEL'),

];
