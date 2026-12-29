@extends('layouts.medical')

@section('title', 'Paiement du rendez-vous | MediRendezVous')

@section('content')
@php
    $fee = number_format((float) $appointment->doctor->consultation_fee, 0, ',', ' ');
    $cardAvailable = $cmiConfigured || $demoMode;
    $selectedMethod = old('method', $cardAvailable ? 'card' : 'clinic');
    if (!$cardAvailable && $selectedMethod === 'card') {
        $selectedMethod = 'clinic';
    }
    $submitLabel = $selectedMethod === 'clinic' ? 'Confirmer le règlement à la clinique' : 'Payer '.$fee.' MAD';
@endphp

<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('patient.dashboard') }}">Mon espace</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Paiement</span>
        </nav>

        <div class="page-head">
            <div>
                <p class="eyebrow">Espace patient</p>
                <h1 class="page-title">Régler votre consultation</h1>
                <p class="page-sub">Rendez-vous confirmé avec {{ $appointment->doctor->user->name }} le {{ $appointment->starts_at->locale('fr')->translatedFormat('j F Y') }} à {{ $appointment->starts_at->format('H:i') }}.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('patient.dashboard') }}">&larr; Mes rendez-vous</a>
            </div>
        </div>

        <div class="payment-layout">
            <section class="panel" aria-labelledby="payment-title">
                <div class="panel-head">
                    <h2 id="payment-title">Moyen de paiement</h2>
                    <span class="badge badge-pending">Non payé</span>
                </div>
                <div class="panel-body">
                    @if($cmiConfigured)
                        <div class="alert alert-info demo-banner" role="note">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10.5" width="14" height="9.5" rx="2"/><path d="M8.5 10.5V7.8a3.5 3.5 0 0 1 7 0v2.7"/><path d="M12 14.2v2.4"/></svg>
                            <span><strong>Paiement sécurisé par CMI :</strong> vous allez être redirigé vers la page de paiement du Centre Monétique Interbancaire (3D Secure). Vos données bancaires sont saisies uniquement chez CMI et ne transitent jamais par MediRendezVous.</span>
                        </div>
                    @elseif($demoMode)
                        <div class="alert alert-warning demo-banner" role="note">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3.5 2.8 19.5h18.4L12 3.5Z"/><path d="M12 10v4.5M12 17.2v.3"/></svg>
                            <span><strong>Mode démonstration :</strong> aucun montant réel n’est débité et aucune donnée bancaire n’est enregistrée. Utilisez la carte de test proposée ci-dessous pour simuler le paiement.</span>
                        </div>
                    @else
                        <div class="alert alert-info demo-banner" role="note">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4.5M12 15.7v.3"/></svg>
                            <span><strong>Paiement en ligne bientôt disponible :</strong> le règlement par carte bancaire n’est pas encore activé. Vous pouvez dès maintenant noter votre règlement au cabinet, à effectuer sur place le jour du rendez-vous.</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-error" role="alert">
                            <ul class="alert-list">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="payment-form" method="POST" action="{{ route('patient.appointments.payment.store', $appointment) }}" data-payment-form data-gateway="{{ $cmiConfigured ? 'cmi' : '' }}" novalidate>
                        @csrf
                        <div class="pay-methods" role="radiogroup" aria-label="Moyen de paiement">
                            <label class="pay-method {{ $selectedMethod === 'card' ? 'is-selected' : '' }} {{ $cardAvailable ? '' : 'is-disabled' }}">
                                <input type="radio" name="method" value="card" @checked($selectedMethod === 'card') @disabled(!$cardAvailable) required>
                                <span class="pay-method-body">
                                    <span class="pay-method-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5.5" width="18" height="13" rx="2.5"/><path d="M3 10h18M7 14.5h4"/></svg>
                                    </span>
                                    <span class="pay-method-text">
                                        @if($cmiConfigured)
                                            <strong>Carte bancaire — CMI</strong>
                                            <em>Paiement en ligne sécurisé 3D Secure (Visa, Mastercard)</em>
                                        @elseif($demoMode)
                                            <strong>Carte bancaire</strong>
                                            <em>Paiement en ligne sécurisé — simulation de test</em>
                                        @else
                                            <strong>Carte bancaire</strong>
                                            <em>Paiement en ligne bientôt disponible</em>
                                        @endif
                                    </span>
                                </span>
                            </label>
                            <label class="pay-method {{ $selectedMethod === 'clinic' ? 'is-selected' : '' }}">
                                <input type="radio" name="method" value="clinic" @checked($selectedMethod === 'clinic')>
                                <span class="pay-method-body">
                                    <span class="pay-method-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V9.5L12 4l8 5.5V20"/><path d="M9.5 20v-5.5h5V20"/><path d="M12 8.6v3.4M10.3 10.3h3.4"/></svg>
                                    </span>
                                    <span class="pay-method-text">
                                        <strong>À régler à la clinique</strong>
                                        <em>Vous réglez sur place le jour du rendez-vous</em>
                                    </span>
                                </span>
                            </label>
                        </div>

                        @if($demoMode)
                            <div class="card-fields" data-card-fields @if($selectedMethod !== 'card') hidden @endif>
                                <div class="field">
                                    <label for="card_holder">Titulaire de la carte</label>
                                    <input id="card_holder" class="input @error('card_holder') is-invalid @enderror" type="text" name="card_holder" value="{{ old('card_holder') }}" placeholder="Nom inscrit sur la carte" maxlength="100" autocomplete="off">
                                    @error('card_holder')
                                        <p class="field-error">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="field">
                                    <label for="card_number">Numéro de carte</label>
                                    <input id="card_number" class="input @error('card_number') is-invalid @enderror" type="text" name="card_number" value="" placeholder="4242 4242 4242 4242" maxlength="23" inputmode="numeric" autocomplete="off">
                                    @error('card_number')
                                        <p class="field-error">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="form-row">
                                    <div class="field">
                                        <label for="card_expiry">Expiration</label>
                                        <input id="card_expiry" class="input @error('card_expiry') is-invalid @enderror" type="text" name="card_expiry" value="{{ old('card_expiry') }}" placeholder="MM/AA" maxlength="5" inputmode="numeric" autocomplete="off">
                                        @error('card_expiry')
                                            <p class="field-error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="field">
                                        <label for="card_cvv">Code de sécurité</label>
                                        <input id="card_cvv" class="input @error('card_cvv') is-invalid @enderror" type="text" name="card_cvv" value="" placeholder="123" maxlength="4" inputmode="numeric" autocomplete="off">
                                        @error('card_cvv')
                                            <p class="field-error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <button class="btn btn-soft btn-sm" type="button" data-fill-demo>Remplir avec la carte de test</button>
                            </div>
                        @endif

                        <div class="form-actions">
                            <button class="btn btn-primary btn-lg" type="submit" data-pay-submit>{{ $submitLabel }}</button>
                            <a class="btn btn-outline" href="{{ route('patient.dashboard') }}">Annuler</a>
                        </div>
                    </form>
                </div>
            </section>

            <aside class="panel" aria-labelledby="recap-title">
                <div class="panel-head">
                    <h2 id="recap-title">Récapitulatif</h2>
                </div>
                <div class="panel-body">
                    <dl class="pay-recap">
                        <div>
                            <dt>Médecin</dt>
                            <dd>
                                {{ $appointment->doctor->user->name }}
                                <span>{{ $appointment->doctor->specialty->name }}</span>
                            </dd>
                        </div>
                        <div>
                            <dt>Date et heure</dt>
                            <dd>{{ $appointment->starts_at->locale('fr')->translatedFormat('l j F Y') }} à {{ $appointment->starts_at->format('H:i') }}</dd>
                        </div>
                        <div>
                            <dt>Lieu</dt>
                            <dd>{{ $appointment->doctor->clinic_address }}</dd>
                        </div>
                        <div>
                            <dt>Motif</dt>
                            <dd>{{ $appointment->reason ?: 'Non précisé' }}</dd>
                        </div>
                    </dl>
                    <div class="pay-total">
                        <span>Montant de la consultation</span>
                        <strong>{{ $fee }} MAD</strong>
                    </div>
                    @if($cmiConfigured)
                        <p class="field-hint">Après validation du paiement chez CMI, vous revenez automatiquement sur MediRendezVous et votre rendez-vous apparaît comme « Payé ».</p>
                    @elseif($demoMode)
                        <p class="field-hint">Après paiement par carte (mode test), le rendez-vous apparaît comme « Payé » dans votre espace patient.</p>
                    @else
                        <p class="field-hint">Le règlement à la clinique ne débite rien en ligne : vous payez sur place le jour de la consultation.</p>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.querySelector('[data-payment-form]');
    if (!form) return;
    var gatewayMode = form.getAttribute('data-gateway') === 'cmi';
    var radios = form.querySelectorAll('input[name="method"]:not([disabled])');
    var cardFields = form.querySelector('[data-card-fields]');
    var submit = form.querySelector('[data-pay-submit]');
    var fee = @json($fee);
    var numberInput = form.querySelector('#card_number');
    var expiryInput = form.querySelector('#card_expiry');
    var cvvInput = form.querySelector('#card_cvv');

    function currentMethod() {
        var checked = form.querySelector('input[name="method"]:checked');
        if (!checked || checked.disabled) return 'clinic';
        return checked.value;
    }

    function syncMethod() {
        var method = currentMethod();
        form.querySelectorAll('.pay-method').forEach(function (label) {
            var input = label.querySelector('input');
            label.classList.toggle('is-selected', input.checked && !input.disabled);
        });
        if (cardFields) {
            cardFields.hidden = method !== 'card';
            cardFields.querySelectorAll('input').forEach(function (input) {
                input.disabled = method !== 'card';
            });
        }
        submit.textContent = method === 'card' ? 'Payer ' + fee + ' MAD' : 'Confirmer le règlement à la clinique';
    }

    radios.forEach(function (radio) {
        radio.addEventListener('change', syncMethod);
    });

    var demoButton = form.querySelector('[data-fill-demo]');
    if (demoButton) {
        demoButton.addEventListener('click', function () {
            form.querySelector('#card_holder').value = @json(auth()->user()->name);
            numberInput.value = '4242 4242 4242 4242';
            expiryInput.value = '12/30';
            cvvInput.value = '123';
        });
    }

    if (numberInput) {
        numberInput.addEventListener('input', function () {
            var digits = numberInput.value.replace(/\D/g, '').slice(0, 19);
            numberInput.value = digits.replace(/(.{4})/g, '$1 ').trim();
        });
    }

    if (expiryInput) {
        expiryInput.addEventListener('input', function () {
            var digits = expiryInput.value.replace(/\D/g, '').slice(0, 4);
            expiryInput.value = digits.length > 2 ? digits.slice(0, 2) + '/' + digits.slice(2) : digits;
        });
    }

    if (cvvInput) {
        cvvInput.addEventListener('input', function () {
            cvvInput.value = cvvInput.value.replace(/\D/g, '').slice(0, 4);
        });
    }

    form.addEventListener('submit', function () {
        var method = currentMethod();
        submit.disabled = true;
        if (method === 'card' && gatewayMode) {
            submit.textContent = 'Redirection vers CMI…';
            return;
        }
        submit.textContent = method === 'card' ? 'Paiement en cours…' : 'Enregistrement…';
        window.setTimeout(function () {
            submit.disabled = false;
            syncMethod();
        }, 4000);
    });

    syncMethod();
})();
</script>
@endpush
