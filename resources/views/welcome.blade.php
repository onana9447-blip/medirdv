@extends('layouts.medical')

@section('title', 'MediRendezVous — Trouvez un médecin et prenez rendez-vous')
@section('meta_description', 'Recherchez un médecin par nom ou spécialité, consultez ses créneaux libres et envoyez votre demande de rendez-vous en ligne avec MediRendezVous.')
@section('body_class', 'page-home')

@php
    $specialtyImageMap = [
        'cardiologie' => 'spec-cardiologie.jpg',
        'dermatologie' => 'spec-dermatologie.jpg',
        'pediatrie' => 'spec-pediatrie.jpg',
        'medecine-generale' => 'consultation.jpg',
        'dentisterie' => 'care.jpg',
        'gynecologie' => 'doctor.jpg',
        'ophtalmologie' => 'clinic.jpg',
    ];
    $demoScenarios = [
        [
            'id' => 'derm',
            'tab' => 'Dermatologie',
            'question' => 'Je cherche un dermatologue à Casablanca cette semaine.',
            'steps' => [
                ['tag' => 'Spécialité', 'tone' => 'mint', 'title' => 'Dermatologie trouvée dans l’annuaire', 'detail' => 'Un praticien actif dans cette spécialité.'],
                ['tag' => 'Médecin', 'tone' => 'info', 'title' => 'Dr Salma El Idrissi · Dermatologie', 'detail' => 'Cabinet Atlas, Casablanca · 9 ans d’expérience · 250 MAD'],
                ['tag' => 'Créneau', 'tone' => 'warn', 'title' => 'Créneaux libres affichés pour la date choisie', 'detail' => 'Le serveur recalcule les disponibilités et retire les créneaux déjà pris.'],
                ['tag' => 'Confirmation', 'tone' => 'mint', 'title' => 'Demande envoyée, en attente de validation', 'detail' => 'Le médecin confirme ou refuse la demande depuis son espace.'],
            ],
        ],
        [
            'id' => 'pedo',
            'tab' => 'Pédiatrie',
            'question' => 'Un pédiatre pour mon enfant, au plus tôt.',
            'steps' => [
                ['tag' => 'Spécialité', 'tone' => 'mint', 'title' => 'Pédiatrie trouvée dans l’annuaire', 'detail' => 'Un praticien actif dans cette spécialité.'],
                ['tag' => 'Médecin', 'tone' => 'info', 'title' => 'Dr Youssef Berrada · Pédiatrie', 'detail' => 'Clinique Al Amal, Casablanca · 11 ans d’expérience · 250 MAD'],
                ['tag' => 'Créneau', 'tone' => 'warn', 'title' => 'Horaires hebdomadaires vérifiés pour la date', 'detail' => 'Les créneaux déjà réservés ou en attente sont retirés de la liste.'],
                ['tag' => 'Confirmation', 'tone' => 'mint', 'title' => 'Demande de rendez-vous envoyée', 'detail' => 'Le suivi se fait dans l’espace patient, avec annulation possible jusqu’à 24 h avant.'],
            ],
        ],
        [
            'id' => 'cardio',
            'tab' => 'Cardiologie',
            'question' => 'Je voudrais un avis en cardiologie.',
            'steps' => [
                ['tag' => 'Spécialité', 'tone' => 'mint', 'title' => 'Cardiologie trouvée dans l’annuaire', 'detail' => 'Un praticien actif dans cette spécialité.'],
                ['tag' => 'Médecin', 'tone' => 'info', 'title' => 'Dr Amine Benjelloun · Cardiologie', 'detail' => 'Résidence Al Manar, Casablanca · 12 ans d’expérience · 250 MAD'],
                ['tag' => 'Créneau', 'tone' => 'warn', 'title' => 'Créneaux calculés à partir des disponibilités', 'detail' => 'Chaque créneau est contrôlé une seconde fois au moment de l’envoi.'],
                ['tag' => 'Confirmation', 'tone' => 'mint', 'title' => 'Rendez-vous en attente de confirmation', 'detail' => 'Le médecin valide la demande ; le statut se met à jour dans votre espace.'],
            ],
        ],
    ];
    $firstScenario = $demoScenarios[0];
@endphp

@section('content')
{{-- ============================== HERO ÉDITORIAL ============================== --}}
<section class="hero-ed" aria-labelledby="hero-title">
    <div class="hero-ed-ghost" aria-hidden="true">
        <span>Le bon médecin,</span>
        <span>au bon créneau.</span>
    </div>

    <div class="container hero-ed-inner">
        <div class="hero-ed-frame">
            <div class="hero-ed-stage">
                <img class="hero-ed-img" src="{{ asset('images/medical/hero-consultation.jpg') }}" alt="Une médecin en blouse blanche échange avec une patiente dans un cabinet lumineux" width="1280" height="853" fetchpriority="high">
                <div class="hero-ed-shade" aria-hidden="true"></div>

                <div class="hero-ed-top">
                    <span class="hero-ed-brand">MediRendezVous <i>— Casablanca</i></span>
                    <nav class="hero-ed-nav" aria-label="Sections de la page">
                        <a href="#specialites">Spécialités</a>
                        <a href="#experience">Recherche</a>
                        <a href="#fonctionnalites">Fonctionnalités</a>
                        <a href="#medecins">Médecins</a>
                    </nav>
                    <a class="hero-ed-book" href="{{ route('doctors.index') }}">( Trouver un médecin )</a>
                </div>

                <div class="hero-ed-copy">
                    <h1 id="hero-title">Le bon médecin,<br><em>au bon créneau.</em></h1>
                    <p class="hero-ed-lead">Recherchez un professionnel de santé, consultez ses disponibilités réelles et envoyez votre demande de rendez-vous en quelques clics — sans appel ni déplacement.</p>
                    <div class="hero-ed-cta">
                        <a class="hero-ed-bracket" href="#experience">( Trouver un médecin )</a>
                        <button class="hero-ed-bracket hero-ed-bracket-ghost" type="button" data-dialog-open="demo-dialog">( Découvrir le parcours )</button>
                    </div>
                </div>
            </div>
        </div>

        <ul class="hero-ed-facts">
            <li>
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                {{ $specialties->count() }} spécialités dans l’annuaire
            </li>
            <li>
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                Créneaux calculés côté serveur
            </li>
            <li>
                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                Espaces patient, médecin et administrateur
            </li>
        </ul>
    </div>
</section>

{{-- ============================== SPÉCIALITÉS ============================== --}}
<section class="section" id="specialites">
    <div class="container">
        <div class="section-head-row">
            <div class="section-head">
                <p class="eyebrow">Domaines de soins</p>
                <h2>Découvrez les <em>spécialités</em></h2>
                <p>Parcourez l’annuaire par spécialité et consultez les profils des praticiens disponibles.</p>
            </div>
            <a class="text-link" href="{{ route('doctors.index') }}">
                Tout l’annuaire
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>

        @if($specialties->isNotEmpty())
            <div class="specialty-grid">
                @foreach($specialties->take(3) as $s)
                    <a class="specialty-card" href="{{ route('doctors.index', ['specialty' => $s->id]) }}">
                        <div class="specialty-media">
                            <img src="{{ asset('images/medical/' . ($specialtyImageMap[$s->slug] ?? 'consultation.jpg')) }}" alt="" loading="lazy">
                        </div>
                        <div class="specialty-body">
                            <div>
                                <h3>{{ $s->name }}</h3>
                                <span>Voir les médecins de cette spécialité</span>
                            </div>
                            <span class="specialty-arrow" aria-hidden="true">
                                <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
            @if($specialties->count() > 3)
                <div class="chip-row">
                    <span class="chip-label">Toutes les spécialités :</span>
                    @foreach($specialties as $s)
                        <a class="chip" href="{{ route('doctors.index', ['specialty' => $s->id]) }}">{{ $s->name }}</a>
                    @endforeach
                </div>
            @endif
        @else
            <div class="panel">
                <div class="empty-state">
                    <h3>Les spécialités arrivent bientôt</h3>
                    <p>L’annuaire sera disponible dès que des spécialités auront été publiées.</p>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ============================== EXPÉRIENCE / RECHERCHE ============================== --}}
<section class="section section-alt" id="experience">
    <div class="container">
        <div class="experience-grid">
            <div class="experience-copy">
                <p class="eyebrow">Recherche</p>
                <h2>Trouvez votre praticien, puis choisissez un <em>créneau.</em></h2>
                <p>La recherche filtre les médecins actifs par nom et par spécialité. Une fois le profil choisi, les créneaux libres s’affichent pour la date de votre choix.</p>
                <ol class="step-list">
                    <li>
                        <span class="step-badge">01</span>
                        <div><strong>Choisissez un médecin</strong><span>Consultez sa spécialité, son expérience, son tarif et son adresse.</span></div>
                    </li>
                    <li>
                        <span class="step-badge">02</span>
                        <div><strong>Consultez les créneaux libres</strong><span>Sélectionnez une date : seuls les créneaux encore disponibles s’affichent.</span></div>
                    </li>
                    <li>
                        <span class="step-badge">03</span>
                        <div><strong>Envoyez votre demande</strong><span>Le médecin la confirme ; vous suivez son statut depuis votre espace patient.</span></div>
                    </li>
                </ol>
            </div>

            <form class="search-panel" action="{{ route('doctors.index') }}" method="GET" aria-labelledby="home-search-title">
                <div class="search-panel-head">
                    <span class="icon-wrap" aria-hidden="true">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/></svg>
                    </span>
                    <div>
                        <h3 id="home-search-title">Que recherchez-vous ?</h3>
                        <p>Recherche dans l’annuaire des médecins actifs</p>
                    </div>
                </div>
                <div class="search-form">
                    <div class="field">
                        <label for="doctor-query">Nom du médecin ou spécialité</label>
                        <input id="doctor-query" class="input" type="search" name="q" placeholder="Ex. : Dr Benjelloun ou Cardiologie" autocomplete="off">
                    </div>
                    <div class="field">
                        <label for="specialty">Spécialité</label>
                        <select id="specialty" class="select" name="specialty">
                            <option value="">Toutes les spécialités</option>
                            @foreach($specialties as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field field-full">
                        <button class="btn btn-primary btn-lg btn-block" type="submit">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/></svg>
                            Rechercher un médecin
                        </button>
                        <p class="field-hint">Vous pouvez laisser les deux champs vides pour afficher tout l’annuaire.</p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- ============================== FONCTIONNALITÉS ============================== --}}
<section class="section" id="fonctionnalites">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Fonctionnalités</p>
            <h2>Tout ce qu’il faut pour réserver <em>sereinement</em></h2>
            <p>De la recherche du praticien jusqu’à la confirmation du rendez-vous, chaque étape est pensée pour éviter les allers-retours et les doublons.</p>
        </div>
        <div class="feature-grid">
            <article class="feature-card">
                <span class="feature-icon" aria-hidden="true">
                    <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/></svg>
                </span>
                <h3>Annuaire filtrable</h3>
                <p>Recherchez par nom ou par spécialité. Seuls les médecins actifs apparaissent dans les résultats.</p>
            </article>
            <article class="feature-card">
                <span class="feature-icon" aria-hidden="true">
                    <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="5" width="16" height="15" rx="2.5"/><path d="M8 3.5v3M16 3.5v3M4 10h16"/><path d="m9 14.5 2 2 4-4"/></svg>
                </span>
                <h3>Créneaux fiables</h3>
                <p>Les disponibilités sont recalculées à chaque demande. Le contrôle serveur et l’index unique empêchent les doubles réservations.</p>
            </article>
            <article class="feature-card">
                <span class="feature-icon" aria-hidden="true">
                    <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9a6 6 0 1 1 12 0c0 4 1.5 5.5 2 6H4c.5-.5 2-2 2-6Z"/><path d="M10 19a2 2 0 0 0 4 0"/></svg>
                </span>
                <h3>Demandes suivies</h3>
                <p>Une demande reste en attente jusqu’à validation par le médecin ou l’administrateur, puis son statut se met à jour dans votre espace.</p>
            </article>
            <article class="feature-card">
                <span class="feature-icon" aria-hidden="true">
                    <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8.5" r="3.2"/><path d="M3.5 19c.6-3 2.8-4.8 5.5-4.8s4.9 1.8 5.5 4.8"/><circle cx="17" cy="9.5" r="2.4"/><path d="M16 14.6c2.3.2 4 1.6 4.5 4.1"/></svg>
                </span>
                <h3>Trois espaces dédiés</h3>
                <p>Patient, médecin et administrateur disposent chacun de leur tableau de bord et des actions qui les concernent.</p>
            </article>
        </div>
    </div>
</section>

{{-- ============================== PROFILS / CAS D'USAGE ============================== --}}
<section class="section section-alt" id="profils">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Pour chaque profil</p>
            <h2>Un espace pensé pour <em>votre rôle</em></h2>
            <p>La même plateforme accompagne les patients, les médecins et l’administrateur, avec des permissions distinctes.</p>
        </div>
        <div class="usecase-grid">
            <article class="usecase-card is-highlight">
                <div class="usecase-media">
                    <img src="{{ asset('images/medical/usecase-patient.jpg') }}" alt="Une patiente prend rendez-vous sur son téléphone depuis son salon" loading="lazy">
                </div>
                <span class="usecase-role">Patients</span>
                <h3>Prendre et suivre vos rendez-vous</h3>
                <p>Cherchez un praticien, envoyez une demande sur un créneau libre et gardez une vue claire sur vos rendez-vous.</p>
                <ul class="check-list">
                    <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg> Recherche par nom et spécialité</li>
                    <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg> Créneaux libres affichés en direct</li>
                    <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg> Annulation en ligne jusqu’à 24 h avant</li>
                </ul>
                @auth
                    <a class="btn btn-dark" href="{{ route('patient.dashboard') }}">Aller à mon espace</a>
                @else
                    <a class="btn btn-dark" href="{{ route('register') }}">Créer un compte patient</a>
                @endauth
            </article>
            <article class="usecase-card">
                <div class="usecase-media">
                    <img src="{{ asset('images/medical/care.jpg') }}" alt="Une médecin commente des images médicales avec un confrère" loading="lazy">
                </div>
                <span class="usecase-role">Médecins</span>
                <h3>Gérer votre semaine de consultations</h3>
                <p>Retrouvez vos rendez-vous dans un planning hebdomadaire et validez les nouvelles demandes en un clic.</p>
                <ul class="check-list">
                    <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg> Planning hebdomadaire par créneau</li>
                    <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg> Acceptation des demandes en attente</li>
                    <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg> Mise à jour du profil et des honoraires</li>
                </ul>
                <a class="btn btn-outline" href="{{ route('login') }}">Accéder à l’espace médecin</a>
            </article>
            <article class="usecase-card">
                <div class="usecase-media">
                    <img src="{{ asset('images/medical/clinic.jpg') }}" alt="Couloir lumineux d’un centre médical moderne" loading="lazy">
                </div>
                <span class="usecase-role">Administrateurs</span>
                <h3>Garder une vue d’ensemble</h3>
                <p>Suivez l’activité de la plateforme : comptes, médecins et demandes de rendez-vous récents.</p>
                <ul class="check-list">
                    <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg> Indicateurs d’activité en temps réel</li>
                    <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg> Confirmation des demandes en attente</li>
                    <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg> Liste des médecins et de leur statut</li>
                </ul>
                <a class="btn btn-outline" href="{{ route('login') }}">Accéder à l’administration</a>
            </article>
        </div>
    </div>
</section>

{{-- ============================== MÉDECINS ============================== --}}
<section class="section" id="medecins">
    <div class="container">
        <div class="section-head-row">
            <div class="section-head">
                <p class="eyebrow">Professionnels de santé</p>
                <h2>Les médecins à <em>découvrir</em></h2>
                <p>Des praticiens sélectionnés à Casablanca, avec leurs spécialités, tarifs, adresses et disponibilités.</p>
            </div>
            <a class="text-link" href="{{ route('doctors.index') }}">
                Voir tous les médecins
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
        @if($doctors->isNotEmpty())
            <div class="doctor-grid">
                @foreach($doctors as $doctor)
                    @include('doctors.partials.card', ['doctor' => $doctor])
                @endforeach
            </div>
        @else
            <div class="panel">
                <div class="empty-state">
                    <span class="empty-icon" aria-hidden="true">
                        <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3v6a4 4 0 0 0 8 0V3"/><path d="M9 13v3.5a4 4 0 0 0 8 0V14"/><circle cx="19" cy="11" r="2.5"/></svg>
                    </span>
                    <h3>Aucun médecin publié pour le moment</h3>
                    <p>Les profils apparaîtront ici dès qu’ils seront ajoutés à l’annuaire.</p>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ============================== PARCOURS PATIENT ============================== --}}
<section class="section section-alt" id="demo">
    <div class="container">
        <div class="demo-band">
            <div>
                <p class="eyebrow">Parcours patient</p>
                <h2>Découvrez le parcours de réservation, <em>étape par étape.</em></h2>
                <p>Choisissez une question d’exemple et suivez chaque étape, de la recherche du praticien jusqu’à la confirmation de la demande.</p>
            </div>
            <div class="demo-actions">
                <button class="btn btn-primary btn-lg" type="button" data-dialog-open="demo-dialog">
                    <svg class="icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.2-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5Z"/></svg>
                    Découvrir le parcours
                </button>
                <a class="btn btn-light btn-lg" href="{{ route('doctors.index') }}">Voir les médecins</a>
            </div>
        </div>
    </div>
</section>

{{-- ============================== DIALOGUE PARCOURS ============================== --}}
<dialog id="demo-dialog" class="app-dialog" aria-labelledby="demo-dialog-title">
    <div class="dialog-head">
        <div>
            <p class="eyebrow">Parcours patient</p>
            <h2 id="demo-dialog-title">Parcours de rendez-vous</h2>
        </div>
        <button class="icon-btn" type="button" data-dialog-close aria-label="Fermer l’aperçu">
            <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
    </div>
    <div class="dialog-body">
        <p class="dialog-lead">Choisissez une question d’exemple, puis avancez étape par étape pour découvrir comment se déroule une prise de rendez-vous sur MediRendezVous.</p>
        <div class="demo-tabs" role="group" aria-label="Choisir une question d’exemple" data-demo-dialog-tabs></div>
        <div class="demo-question"><span class="demo-question-label">Vous</span><p data-demo-dialog-question>{{ $firstScenario['question'] }}</p></div>
        <div class="demo-stage" data-demo-dialog-stage></div>
        <div class="demo-progress">
            <span class="demo-dots" data-demo-dialog-dots aria-hidden="true"></span>
            <span data-demo-dialog-progress role="status" aria-live="polite">Étape 1 sur 4</span>
        </div>
    </div>
    <div class="dialog-foot">
        <button class="btn btn-outline" type="button" data-demo-dialog-prev>Précédent</button>
        <div class="demo-nav">
            <button class="btn btn-ghost" type="button" data-dialog-close>Fermer</button>
            <button class="btn btn-primary" type="button" data-demo-dialog-next>Suivant</button>
        </div>
    </div>
</dialog>
@endsection

@push('scripts')
<script>
(function () {
    var scenarios = @json($demoScenarios);
    var toneClass = { mint: 'tag-mint', info: 'tag-info', warn: 'tag-warn', neutral: 'tag-neutral' };
    var pad = function (n) { return (n < 10 ? '0' : '') + n; };

    var dialog = document.getElementById('demo-dialog');
    if (!dialog) return;
    var state = { scenarioId: scenarios[0].id, step: 0 };
    var tabsBox = dialog.querySelector('[data-demo-dialog-tabs]');
    var questionBox = dialog.querySelector('[data-demo-dialog-question]');
    var stageBox = dialog.querySelector('[data-demo-dialog-stage]');
    var dotsBox = dialog.querySelector('[data-demo-dialog-dots]');
    var progressBox = dialog.querySelector('[data-demo-dialog-progress]');
    var prevBtn = dialog.querySelector('[data-demo-dialog-prev]');
    var nextBtn = dialog.querySelector('[data-demo-dialog-next]');

    function current() {
        return scenarios.find(function (s) { return s.id === state.scenarioId; }) || scenarios[0];
    }

    function renderDialog() {
        var scenario = current();
        var total = scenario.steps.length;
        var step = scenario.steps[state.step];
        tabsBox.innerHTML = scenarios.map(function (s) {
            return '<button class="pw-tab" type="button" data-demo-dialog-tab="' + s.id + '" aria-pressed="' + (s.id === scenario.id ? 'true' : 'false') + '">' + s.tab + '</button>';
        }).join('');
        questionBox.textContent = scenario.question;
        stageBox.innerHTML = '<div class="demo-step-card">' +
            '<div class="pw-step-head"><span class="pw-step-num">' + pad(state.step + 1) + '</span><span class="tag ' + (toneClass[step.tone] || 'tag-neutral') + '">' + step.tag + '</span></div>' +
            '<h3>' + step.title + '</h3>' +
            '<p>' + step.detail + '</p>' +
            '<div class="demo-step-meta">Étape ' + (state.step + 1) + ' sur ' + total + ' · Aperçu du parcours</div>' +
        '</div>';
        dotsBox.innerHTML = scenario.steps.map(function (_, i) {
            var cls = i < state.step ? 'is-done' : (i === state.step ? 'is-current' : '');
            return '<i class="' + cls + '"></i>';
        }).join('');
        progressBox.textContent = 'Étape ' + (state.step + 1) + ' sur ' + total;
        prevBtn.disabled = state.step === 0;
        var last = state.step === total - 1;
        nextBtn.textContent = last ? 'Recommencer' : 'Suivant';
        nextBtn.setAttribute('aria-label', last ? 'Recommencer le parcours' : 'Étape suivante');
    }

    tabsBox.addEventListener('click', function (event) {
        var tab = event.target.closest('[data-demo-dialog-tab]');
        if (!tab) return;
        state.scenarioId = tab.getAttribute('data-demo-dialog-tab');
        state.step = 0;
        renderDialog();
    });
    prevBtn.addEventListener('click', function () {
        if (state.step > 0) { state.step -= 1; renderDialog(); }
    });
    nextBtn.addEventListener('click', function () {
        var total = current().steps.length;
        state.step = state.step < total - 1 ? state.step + 1 : 0;
        renderDialog();
    });
    dialog.addEventListener('close', function () {
        state.step = 0;
    });
    document.querySelectorAll('[data-dialog-open="demo-dialog"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            state.step = 0;
            renderDialog();
        });
    });
    renderDialog();
})();
</script>
@endpush
