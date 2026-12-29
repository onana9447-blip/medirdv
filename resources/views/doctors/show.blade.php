@extends('layouts.medical')

@section('title', $doctor->user->name.' — '.$doctor->specialty->name.' | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('doctors.index') }}">Médecins</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $doctor->user->name }}</span>
        </nav>

        <section class="panel profile-card" aria-labelledby="doctor-name">
            <span class="avatar avatar-xl" aria-hidden="true">
                @if($doctor->photo_path)
                    <img src="{{ asset('storage/'.$doctor->photo_path) }}" alt="">
                @else
                    {{ mb_strtoupper(mb_substr($doctor->user->name, 0, 1)) }}
                @endif
            </span>
            <div>
                <span class="badge badge-mint badge-plain">{{ $doctor->specialty->name }}</span>
                <h1 id="doctor-name">{{ $doctor->user->name }}</h1>
                @if($ratingCount > 0)
                    <a class="profile-rating" href="#avis" aria-label="Voir les avis clients : {{ number_format($ratingAvg, 1, ',', ' ') }} sur 5, {{ $ratingCount }} avis">
                        @include('doctors.partials.stars', ['rating' => $ratingAvg, 'size' => 'md'])
                        <strong>{{ number_format($ratingAvg, 1, ',', ' ') }}</strong>
                        <span>&middot; {{ $ratingCount }} {{ $ratingCount > 1 ? 'avis patients' : 'avis patient' }}</span>
                    </a>
                @else
                    <p class="profile-rating profile-rating-empty">Aucun avis patient pour le moment</p>
                @endif
                <ul class="profile-meta">
                    <li>
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s6.5-5.4 6.5-11a6.5 6.5 0 1 0-13 0c0 5.6 6.5 11 6.5 11Z"/><circle cx="12" cy="10" r="2.3"/></svg>
                        {{ $doctor->clinic_address }}
                    </li>
                    <li>
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3.5" y="7" width="17" height="12" rx="2.5"/><path d="M8.5 7V5.5A1.5 1.5 0 0 1 10 4h4a1.5 1.5 0 0 1 1.5 1.5V7M3.5 12.5h17"/></svg>
                        {{ $doctor->experience_years }} ans d’expérience
                    </li>
                    <li>
                        <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3.5" y="6" width="17" height="13" rx="2.5"/><path d="M3.5 10h17M7 15h4"/></svg>
                        {{ number_format((float) $doctor->consultation_fee, 0, ',', ' ') }} MAD la consultation
                    </li>
                </ul>
                @if($doctor->bio)
                    <p class="profile-bio">{{ $doctor->bio }}</p>
                @endif
            </div>
        </section>

        <div class="booking-layout">
            <section class="panel" aria-labelledby="booking-title">
                <div class="panel-head">
                    <h2 id="booking-title">Demander un rendez-vous</h2>
                </div>
                <div class="panel-body">
                    @auth
                        @if(auth()->user()->role === 'patient')
                            <form class="booking-form" method="POST" action="{{ route('patient.appointments.store', $doctor) }}" data-booking-form data-slots-url="{{ route('appointments.slots', $doctor) }}">
                                @csrf
                                <div class="form-row">
                                    <div class="field">
                                        <label for="booking-date">Date</label>
                                        <input id="booking-date" class="input @error('date') is-invalid @enderror" type="date" name="date" min="{{ today()->toDateString() }}" value="{{ old('date') }}" required>
                                        @error('date')
                                            <p class="field-error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="field">
                                        <label for="booking-time">Créneau</label>
                                        <select id="booking-time" class="select @error('time') is-invalid @enderror" name="time" required disabled>
                                            <option value="">Choisissez d’abord une date</option>
                                        </select>
                                        @error('time')
                                            <p class="field-error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <p class="field-hint slot-status" id="slot-status" role="status" aria-live="polite">Sélectionnez une date pour afficher les créneaux libres.</p>
                                <div class="field">
                                    <label for="booking-reason">Motif de consultation <span class="label-optional">(facultatif)</span></label>
                                    <textarea id="booking-reason" class="textarea @error('reason') is-invalid @enderror" name="reason" rows="3" maxlength="2000" placeholder="Décrivez brièvement le motif de votre visite">{{ old('reason') }}</textarea>
                                    @error('reason')
                                        <p class="field-error">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="form-actions">
                                    <button class="btn btn-primary btn-lg" type="submit">Envoyer la demande</button>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-info">
                                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.5v.5"/></svg>
                                <span>Seul un compte patient peut envoyer une demande de rendez-vous. Vous êtes connecté avec un autre rôle : <a href="{{ route('dashboard') }}">ouvrir mon espace</a>.</span>
                            </div>
                        @endif
                    @else
                        <div class="empty-state">
                            <span class="empty-icon" aria-hidden="true">
                                <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="5" width="16" height="15" rx="2.5"/><path d="M8 3.5v3M16 3.5v3M4 10h16"/><path d="m9 14.5 2 2 4-4"/></svg>
                            </span>
                            <h3>Connectez-vous pour réserver</h3>
                            <p>Créez un compte patient ou connectez-vous pour choisir une date et envoyer votre demande à {{ $doctor->user->name }}.</p>
                            <div class="form-actions">
                                <a class="btn btn-primary" href="{{ route('login') }}">Se connecter</a>
                                <a class="btn btn-outline" href="{{ route('register') }}">Créer un compte</a>
                            </div>
                        </div>
                    @endauth
                </div>
            </section>

            <aside class="panel" aria-labelledby="booking-how">
                <div class="panel-head">
                    <h2 id="booking-how">Comment se passe la demande ?</h2>
                </div>
                <div class="panel-body">
                    <ol class="aside-steps">
                        <li>
                            <span class="step-dot">1</span>
                            <div>
                                <strong>Vous choisissez un créneau libre</strong>
                                <span>Les disponibilités du médecin sont vérifiées une dernière fois au moment de l’envoi.</span>
                            </div>
                        </li>
                        <li>
                            <span class="step-dot">2</span>
                            <div>
                                <strong>Le médecin reçoit votre demande</strong>
                                <span>Elle reste « En attente » tant qu’elle n’a pas été confirmée.</span>
                            </div>
                        </li>
                        <li>
                            <span class="step-dot">3</span>
                            <div>
                                <strong>Vous suivez son statut</strong>
                                <span>Retrouvez le rendez-vous dans votre espace patient. L’annulation en ligne reste possible jusqu’à 24 h avant tant que la demande est en attente.</span>
                            </div>
                        </li>
                    </ol>
                </div>
            </aside>
        </div>

        @php
            $distribution = $reviews->groupBy('rating')->map->count();
        @endphp
        <section class="panel reviews-panel" id="avis" aria-labelledby="avis-title">
            <div class="panel-head">
                <h2 id="avis-title">Avis des patients</h2>
                <span class="count">{{ $ratingCount }} {{ $ratingCount > 1 ? 'avis publiés' : 'avis publié' }}</span>
            </div>
            <div class="panel-body">
                <div class="reviews-layout">
                    <div class="reviews-main">
                        <div class="reviews-summary">
                            <div class="reviews-score">
                                <strong>{{ $ratingCount ? number_format($ratingAvg, 1, ',', ' ') : '—' }}</strong>
                                @include('doctors.partials.stars', ['rating' => $ratingAvg ?? 0, 'size' => 'lg'])
                                <span>sur 5 &middot; {{ $ratingCount }} {{ $ratingCount > 1 ? 'avis' : 'avis' }}</span>
                            </div>
                            @if($ratingCount > 0)
                                <ul class="rating-bars" aria-label="Répartition des notes">
                                    @for($star = 5; $star >= 1; $star--)
                                        @php
                                            $starCount = $distribution[$star] ?? 0;
                                            $starPercent = $ratingCount ? round($starCount / $ratingCount * 100) : 0;
                                        @endphp
                                        <li>
                                            <span class="rating-bar-label">{{ $star }} <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9L12 2.6Z"/></svg></span>
                                            <span class="rating-bar-track"><span class="rating-bar-fill" style="width: {{ $starPercent }}%"></span></span>
                                            <span class="rating-bar-count">{{ $starCount }}</span>
                                        </li>
                                    @endfor
                                </ul>
                            @endif
                        </div>

                        @if($reviews->isNotEmpty())
                            <ul class="review-list">
                                @foreach($reviews as $review)
                                    <li class="review-item">
                                        <div class="review-head">
                                            <div class="review-author">
                                                <span class="review-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($review->patient->name, 0, 1)) }}</span>
                                                <div>
                                                    <strong>{{ $review->patient->name }}</strong>
                                                    <span>{{ $review->created_at->locale('fr')->translatedFormat('j F Y') }}</span>
                                                </div>
                                            </div>
                                            @include('doctors.partials.stars', ['rating' => $review->rating, 'size' => 'sm'])
                                        </div>
                                        <p class="review-comment">{{ $review->comment }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="reviews-empty">Aucun avis pour le moment. Soyez le premier à partager votre expérience après votre consultation.</p>
                        @endif
                    </div>

                    <aside class="reviews-aside">
                        <div class="review-form-card">
                            <h3>Laisser un avis</h3>
                            @auth
                                @if(auth()->user()->role === 'patient')
                                    @if($userReview)
                                        <p class="review-form-hint">Vous avez déjà publié un avis pour ce médecin :</p>
                                        <div class="review-mine">
                                            @include('doctors.partials.stars', ['rating' => $userReview->rating, 'size' => 'sm'])
                                            <p class="review-comment">{{ $userReview->comment }}</p>
                                        </div>
                                    @elseif($canReview)
                                        @if($errors->any())
                                            <div class="alert alert-error" role="alert">
                                                <ul class="alert-list">
                                                    @foreach($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                        <form class="review-form" method="POST" action="{{ route('patient.reviews.store', $doctor) }}">
                                            @csrf
                                            <fieldset class="field star-field">
                                                <legend>Votre note</legend>
                                                <div class="star-picker">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <input class="star-input" type="radio" id="star-{{ $i }}" name="rating" value="{{ $i }}" @checked((string) old('rating') === (string) $i) required>
                                                        <label class="star-label" for="star-{{ $i }}" title="{{ $i }} étoile{{ $i > 1 ? 's' : '' }}">
                                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.6l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.4l-5.8 3.1 1.1-6.5L2.6 9.4l6.5-.9L12 2.6Z"/></svg>
                                                            <span class="sr-only">{{ $i }} étoile{{ $i > 1 ? 's' : '' }}</span>
                                                        </label>
                                                    @endfor
                                                </div>
                                            </fieldset>
                                            <div class="field">
                                                <label for="review-comment">Votre commentaire</label>
                                                <textarea id="review-comment" name="comment" class="textarea @error('comment') is-invalid @enderror" rows="4" maxlength="1000" placeholder="Partagez votre expérience : accueil, écoute, clarté des explications…" required>{{ old('comment') }}</textarea>
                                            </div>
                                            <button class="btn btn-primary btn-block" type="submit">Publier mon avis</button>
                                        </form>
                                    @else
                                        <p class="review-form-hint">Vous pourrez laisser un avis dès qu’un rendez-vous avec {{ $doctor->user->name }} aura été confirmé.</p>
                                        <a class="btn btn-outline btn-block" href="{{ route('patient.dashboard') }}">Voir mes rendez-vous</a>
                                    @endif
                                @else
                                    <p class="review-form-hint">Seul un compte patient ayant consulté ce médecin peut publier un avis.</p>
                                @endif
                            @else
                                <p class="review-form-hint">Vous avez déjà consulté {{ $doctor->user->name }} ? Connectez-vous avec votre compte patient pour partager votre expérience.</p>
                                <div class="form-actions">
                                    <a class="btn btn-primary" href="{{ route('login') }}">Se connecter</a>
                                    <a class="btn btn-outline" href="{{ route('register') }}">Créer un compte</a>
                                </div>
                            @endauth
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.querySelector('[data-booking-form]');
    if (!form) return;
    var dateInput = form.querySelector('#booking-date');
    var timeSelect = form.querySelector('#booking-time');
    var status = form.querySelector('#slot-status');
    var url = form.getAttribute('data-slots-url');
    var defaultHint = 'Sélectionnez une date pour afficher les créneaux libres.';

    function setOptions(placeholder, disabled) {
        timeSelect.innerHTML = '';
        var option = document.createElement('option');
        option.value = '';
        option.textContent = placeholder;
        timeSelect.appendChild(option);
        timeSelect.disabled = disabled;
    }

    async function loadSlots() {
        if (!dateInput.value) {
            setOptions('Choisissez d’abord une date', true);
            status.textContent = defaultHint;
            return;
        }
        setOptions('Chargement des créneaux…', true);
        status.textContent = 'Recherche des créneaux libres…';
        try {
            var response = await fetch(url + '?date=' + encodeURIComponent(dateInput.value), { headers: { 'Accept': 'application/json' } });
            if (!response.ok) throw new Error('HTTP ' + response.status);
            var slots = await response.json();
            if (!Array.isArray(slots) || slots.length === 0) {
                setOptions('Aucun créneau disponible', true);
                status.textContent = 'Aucun créneau libre pour cette date. Essayez une autre date.';
                return;
            }
            setOptions('Choisir un créneau', false);
            slots.forEach(function (slot) {
                var option = document.createElement('option');
                option.value = slot;
                option.textContent = slot;
                timeSelect.appendChild(option);
            });
            status.textContent = slots.length + (slots.length > 1 ? ' créneaux libres' : ' créneau libre') + ' pour cette date.';
        } catch (error) {
            setOptions('Créneaux indisponibles', true);
            status.textContent = 'Impossible de charger les créneaux pour le moment. Réessayez dans un instant.';
        }
    }

    dateInput.addEventListener('change', loadSlots);
    if (dateInput.value) loadSlots();
})();
</script>
@endpush
