<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MediRendezVous — Rendez-vous médicaux')</title>
    <meta name="description" content="@yield('meta_description', 'MediRendezVous : trouvez un médecin, consultez ses créneaux libres et envoyez votre demande de rendez-vous en ligne.')">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/medirdv.css') }}">
    @stack('styles')
</head>
<body class="@yield('body_class')">
<a class="skip-link" href="#contenu">Aller au contenu</a>

<header class="site-header">
    <div class="container site-header-inner">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            </span>
            MediRendezVous
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-menu" aria-label="Ouvrir le menu">
            <svg class="icon icon-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            <svg class="icon icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>

        <div class="site-menu" id="site-menu">
            <nav class="site-nav" aria-label="Navigation principale">
                <a class="nav-link" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Accueil</a>
                <a class="nav-link" href="{{ route('doctors.index') }}" @if(request()->routeIs('doctors.*')) aria-current="page" @endif>Médecins</a>
                <a class="nav-link" href="{{ route('home') }}#fonctionnalites">Fonctionnalités</a>
                <a class="nav-link" href="{{ route('home') }}#demo">Parcours</a>
            </nav>

            <div class="site-actions">
                @auth
                    <span class="nav-user">
                        <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span>{{ auth()->user()->name }}</span>
                    </span>
                    <a class="btn btn-primary btn-sm" href="{{ route('dashboard') }}">
                        Mon espace
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a class="nav-link" href="{{ route('profile.edit') }}" @if(request()->routeIs('profile.*')) aria-current="page" @endif>Mon profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-link" type="submit">Déconnexion</button>
                    </form>
                @else
                    <a class="nav-link" href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Connexion</a>
                    <a class="btn btn-primary" href="{{ route('register') }}">
                        Créer un compte
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>

<main id="contenu">
    @if(session('status') && !in_array(session('status'), ['profile-updated', 'password-updated', 'verification-link-sent'], true))
        <div class="container">
            <div class="flash" role="status">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                    MediRendezVous
                </a>
                <p>Votre santé, à portée de rendez-vous. Recherchez un praticien, choisissez un créneau libre et suivez votre demande en ligne.</p>
            </div>
            <div>
                <p class="footer-title">Plateforme</p>
                <div class="footer-links">
                    <a href="{{ route('home') }}">Accueil</a>
                    <a href="{{ route('doctors.index') }}">Trouver un médecin</a>
                    <a href="{{ route('home') }}#fonctionnalites">Fonctionnalités</a>
                    <a href="{{ route('home') }}#demo">Parcours patient</a>
                </div>
            </div>
            <div>
                <p class="footer-title">Espaces</p>
                <div class="footer-links">
                    <a href="{{ route('dashboard') }}">Espace patient</a>
                    <a href="{{ route('dashboard') }}">Espace médecin</a>
                    <a href="{{ route('dashboard') }}">Espace administrateur</a>
                    <a href="{{ route('profile.edit') }}">Mon profil</a>
                </div>
            </div>
            <div>
                <p class="footer-title">Contact</p>
                <div class="footer-links">
                    <a href="https://wa.me/212702938680" target="_blank" rel="noopener noreferrer">WhatsApp : +212 702 938 680</a>
                    <span>Casablanca, Maroc</span>
                    <span>Réponse aux demandes en ligne</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} MediRendezVous — Tous droits réservés.</span>
            <span class="footer-legal">
                <a href="{{ route('legal.mentions') }}">Mentions légales</a>
                <span aria-hidden="true">·</span>
                <a href="{{ route('legal.privacy') }}">Politique de confidentialité</a>
            </span>
        </div>
    </div>
</footer>

<a class="wa-float" href="https://wa.me/212702938680" target="_blank" rel="noopener noreferrer" aria-label="Contacter MediRendezVous sur WhatsApp">
    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 11.6a8.4 8.4 0 0 1-12.3 7.5L4 20.2l1.2-4a8.4 8.4 0 1 1 15.3-4.6Z"/><path d="M9.2 8.4c.2-.5.4-.5.7-.5h.5c.2 0 .4 0 .6.5l.7 1.7c.1.3 0 .5-.1.7l-.5.6c-.1.2-.2.3 0 .6.4.7 1 1.4 1.7 1.9.5.4.9.6 1.2.7.3.1.4 0 .6-.2l.6-.7c.2-.2.4-.2.6-.1l1.7.8c.2.1.4.2.4.4 0 .5-.3 1.2-.8 1.5-.5.3-1.1.4-1.9.3-1-.1-2.5-.6-4-1.9-1.8-1.6-2.8-3.4-3-4.4-.1-.6 0-1.3.3-1.9Z" fill="currentColor" stroke="none"/></svg>
</a>

<dialog id="confirm-dialog" class="app-dialog confirm-dialog" aria-labelledby="confirm-dialog-title" aria-describedby="confirm-dialog-message">
    <div class="confirm-body">
        <span class="confirm-icon" aria-hidden="true">
            <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8.5v5"/><circle cx="12" cy="16.7" r=".8" fill="currentColor" stroke="none"/><path d="M10.3 4.3 2.9 17.2a1.9 1.9 0 0 0 1.7 2.8h14.8a1.9 1.9 0 0 0 1.7-2.8L13.7 4.3a1.9 1.9 0 0 0-3.4 0Z"/></svg>
        </span>
        <div>
            <h2 id="confirm-dialog-title" data-confirm-title>Confirmer l’action</h2>
            <p id="confirm-dialog-message" data-confirm-message></p>
        </div>
    </div>
    <div class="dialog-foot confirm-foot">
        <button class="btn btn-outline" type="button" data-confirm-cancel>Annuler</button>
        <button class="btn btn-primary" type="button" data-confirm-ok>Confirmer</button>
    </div>
</dialog>

<script>
(function () {
    var toggle = document.querySelector('.nav-toggle');
    var menu = document.getElementById('site-menu');
    if (toggle && menu) {
        var setOpen = function (open) {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
            menu.classList.toggle('is-open', open);
        };
        toggle.addEventListener('click', function () {
            setOpen(!menu.classList.contains('is-open'));
        });
        menu.addEventListener('click', function (event) {
            if (event.target.closest('a')) setOpen(false);
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && menu.classList.contains('is-open')) {
                setOpen(false);
                toggle.focus();
            }
        });
    }

    document.addEventListener('click', function (event) {
        var opener = event.target.closest('[data-dialog-open]');
        if (opener) {
            var dialog = document.getElementById(opener.getAttribute('data-dialog-open'));
            if (dialog && typeof dialog.showModal === 'function') {
                dialog.showModal();
            }
        }
        var closer = event.target.closest('[data-dialog-close]');
        if (closer) {
            var parentDialog = closer.closest('dialog');
            if (parentDialog) parentDialog.close();
        }
    });

    document.querySelectorAll('dialog').forEach(function (dialog) {
        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) dialog.close();
        });
    });
})();
</script>
<script>
(function () {
    var dialog = document.getElementById('confirm-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    var titleEl = dialog.querySelector('[data-confirm-title]');
    var messageEl = dialog.querySelector('[data-confirm-message]');
    var okBtn = dialog.querySelector('[data-confirm-ok]');
    var cancelBtn = dialog.querySelector('[data-confirm-cancel]');
    var pendingForm = null;

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        var message = form.getAttribute('data-confirm');
        if (!message) return;
        if (form.getAttribute('data-confirmed') === '1') {
            form.removeAttribute('data-confirmed');
            return;
        }
        event.preventDefault();
        pendingForm = form;
        titleEl.textContent = form.getAttribute('data-confirm-title') || 'Confirmer l’action';
        messageEl.textContent = message;
        okBtn.textContent = form.getAttribute('data-confirm-ok') || 'Confirmer';
        var variant = form.getAttribute('data-confirm-variant');
        okBtn.className = 'btn ' + (variant === 'danger' ? 'btn-danger' : 'btn-primary');
        dialog.classList.toggle('is-danger', variant === 'danger');
        dialog.showModal();
    }, true);

    okBtn.addEventListener('click', function () {
        if (!pendingForm) return;
        var form = pendingForm;
        pendingForm = null;
        form.setAttribute('data-confirmed', '1');
        dialog.close();
        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.submit();
        }
    });

    cancelBtn.addEventListener('click', function () {
        dialog.close();
    });

    dialog.addEventListener('close', function () {
        pendingForm = null;
    });
})();
</script>
@stack('scripts')
</body>
</html>
