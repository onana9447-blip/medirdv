<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Connexion') — MediRendezVous</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/medirdv.css') }}">
</head>
<body class="auth-body">
<a class="skip-link" href="#contenu">Aller au formulaire</a>

<div class="auth-shell">
    <aside class="auth-panel" aria-label="Présentation de MediRendezVous">
        <div>
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                </span>
                MediRendezVous
            </a>
        </div>

        <div class="auth-pitch">
            <p class="eyebrow">Espace sécurisé</p>
            <h1>Votre santé, à portée de rendez-vous.</h1>
            <p>Un seul compte pour chercher un médecin, demander un créneau libre et suivre chaque demande en ligne.</p>
            <ul class="check-list">
                <li>
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                    <span>Annuaire de médecins par spécialité</span>
                </li>
                <li>
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                    <span>Créneaux libres calculés côté serveur</span>
                </li>
                <li>
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                    <span>Suivi clair : en attente, confirmé, terminé ou annulé</span>
                </li>
            </ul>
        </div>

        <figure class="auth-photo">
            <img src="{{ asset('images/medical/care.jpg') }}" alt="Une médecin commente des images médicales avec un confrère" loading="lazy">
        </figure>

        <a class="back-link" href="{{ route('home') }}">
            <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
            Retour à l’accueil
        </a>
    </aside>

    <main class="auth-main" id="contenu">
        <div class="auth-card @yield('card_class')">
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
