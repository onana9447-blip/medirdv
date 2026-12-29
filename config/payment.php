<?php

return [

    /*
    | Mode démonstration : autorise une carte de test locale quand aucun compte
    | marchand CMI n'est configuré. À laisser désactivé en production.
    */

    'demo_mode' => (bool) env('PAYMENT_DEMO_MODE', false),

];
