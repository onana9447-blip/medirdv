@extends('layouts.medical')

@section('title', 'Paiements en ligne | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('admin.dashboard') }}">Administration</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Paiements</span>
        </nav>

        <div class="page-head">
            <div>
                <p class="eyebrow">Administration</p>
                <h1 class="page-title">Paiements en ligne</h1>
                <p class="page-sub">Encaissez les consultations par carte bancaire avec la passerelle sécurisée CMI (Centre Monétique Interbancaire).</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">&larr; Administration</a>
            </div>
        </div>

        <div class="admin-columns">
            <section class="panel" aria-labelledby="cmi-settings-title">
                <div class="panel-head">
                    <h2 id="cmi-settings-title">Compte marchand CMI</h2>
                    @if($settings['configured'])
                        <span class="badge badge-confirmed">CMI activé</span>
                    @else
                        <span class="badge badge-pending">Non configuré</span>
                    @endif
                </div>
                <div class="panel-body">
                    @if($errors->any())
                        <div class="alert alert-error" role="alert" style="margin-bottom:16px;">
                            <ul class="alert-list">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="mail-form" method="POST" action="{{ route('admin.payment.update') }}" autocomplete="off">
                        @csrf
                        <div class="field">
                            <label for="environment">Environnement CMI</label>
                            <select id="environment" class="input @error('environment') is-invalid @enderror" name="environment" required>
                                <option value="test" @selected(old('environment', $settings['environment']) === 'test')>Test — plateforme de test CMI (testpayment.cmi.co.ma)</option>
                                <option value="production" @selected(old('environment', $settings['environment']) === 'production')>Production — paiements réels (payment.cmi.co.ma)</option>
                            </select>
                            <p class="field-hint">Commencez par « Test » avec les identifiants de test fournis par CMI, puis passez en « Production » une fois les tests validés.</p>
                        </div>

                        <div class="field">
                            <label for="client_id">Identifiant marchand (clientid)</label>
                            <input id="client_id" class="input @error('client_id') is-invalid @enderror" type="text" name="client_id" value="{{ old('client_id', $settings['client_id']) }}" placeholder="Ex. 600012345" maxlength="40" spellcheck="false">
                            <p class="field-hint">Identifiant remis par le CMI avec votre contrat e-commerce. Pour désactiver le paiement par carte, videz ce champ puis enregistrez (la clé marchande sera effacée).</p>
                        </div>

                        <div class="field">
                            <label for="store_key">Clé marchande (storekey)</label>
                            <input id="store_key" class="input @error('store_key') is-invalid @enderror" type="password" name="store_key" placeholder="{{ $settings['has_store_key'] ? 'Laisser vide pour conserver la clé actuelle' : 'Clé secrète remise par CMI' }}" maxlength="300" autocomplete="new-password" spellcheck="false">
                            @if($settings['has_store_key'])
                                <p class="field-hint">Une clé marchande est déjà enregistrée. Laissez vide pour la conserver, ou saisissez-en une nouvelle.</p>
                            @else
                                <p class="field-hint">Clé secrète remise par CMI, stockée uniquement dans le fichier <code>.env</code> du serveur (jamais dans la base de données ni affichée).</p>
                            @endif
                        </div>

                        <label class="check-field">
                            <input type="checkbox" name="demo_mode" value="1" @checked(old('demo_mode', $settings['demo_mode']))>
                            <span>
                                <strong>Mode démonstration (tests locaux)</strong>
                                Autorise l’ancienne carte de test interne quand CMI n’est pas configuré. À laisser décoché en production.
                            </span>
                        </label>

                        <div class="form-actions">
                            <button class="btn btn-primary" type="submit">Enregistrer les paramètres</button>
                            <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">Retour</a>
                        </div>
                    </form>

                    <div class="alert alert-info" style="margin-top:18px;">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10.5" width="14" height="9.5" rx="2"/><path d="M8.5 10.5V7.8a3.5 3.5 0 0 1 7 0v2.7"/><path d="M12 14.2v2.4"/></svg>
                        <span>Le paiement se fait sur la page sécurisée du <strong>CMI</strong> (3D Secure). Aucune donnée de carte n’est saisie ni stockée sur MediRendezVous : le site reçoit uniquement la confirmation signée du paiement.</span>
                    </div>
                </div>
            </section>

            <div class="stack">
                <section class="panel" aria-labelledby="cmi-status-title">
                    <div class="panel-head">
                        <h2 id="cmi-status-title">État du paiement en ligne</h2>
                    </div>
                    <div class="panel-body">
                        <dl class="pay-recap">
                            <div>
                                <dt>Passerelle carte bancaire</dt>
                                <dd>
                                    @if($settings['configured'])
                                        CMI — {{ $settings['is_production'] ? 'Production (paiements réels)' : 'Test' }}
                                        <span>Redirection 3D Secure et capture automatique après confirmation</span>
                                    @else
                                        Désactivée
                                        <span>Seul le règlement à la clinique est proposé aux patients</span>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt>Identifiant marchand</dt>
                                <dd>{{ $settings['client_id'] ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt>Clé marchande</dt>
                                <dd>{{ $settings['has_store_key'] ? 'Enregistrée' : 'Non renseignée' }}</dd>
                            </div>
                            <div>
                                <dt>Page de paiement CMI</dt>
                                <dd><code>{{ $settings['gateway_url'] }}</code></dd>
                            </div>
                            <div>
                                <dt>URL de confirmation CMI (callback)</dt>
                                <dd><code>{{ $settings['callback_url'] }}</code><span>Adresse construite depuis APP_URL : elle doit être publique en https:// pour que CMI puisse renvoyer la confirmation (en local, testez sur le site en ligne ou via un tunnel https).</span></dd>
                            </div>
                            <div>
                                <dt>Retour du patient</dt>
                                <dd><code>{{ $settings['return_ok_url'] }}</code><span class="cmi-code-gap">Échec : <code>{{ $settings['return_fail_url'] }}</code></span></dd>
                            </div>
                            <div>
                                <dt>Mode démonstration</dt>
                                <dd>{{ $settings['demo_mode'] ? 'Activé' : 'Désactivé' }}</dd>
                            </div>
                        </dl>
                    </div>
                </section>

                <section class="panel" aria-labelledby="cmi-test-title">
                    <div class="panel-head">
                        <h2 id="cmi-test-title">Vérifier la configuration</h2>
                    </div>
                    <div class="panel-body">
                        <form class="mail-form" method="POST" action="{{ route('admin.payment.test') }}" autocomplete="off">
                            @csrf
                            <p class="field-hint" style="margin:0;">Le test vérifie que le formulaire de paiement signé est généré et que la page CMI répond. Aucun paiement n’est déclenché.</p>
                            <div class="form-actions">
                                <button class="btn btn-outline" type="submit" @disabled(!$settings['configured'])>Tester la configuration CMI</button>
                            </div>
                        </form>
                    </div>
                </section>

                <section class="panel" aria-labelledby="cmi-help-title">
                    <div class="panel-head">
                        <h2 id="cmi-help-title">Comment encaisser réellement</h2>
                    </div>
                    <div class="panel-body">
                        <ol class="cmi-steps">
                            <li>Signez un contrat e-commerce avec le <strong>CMI</strong> via votre banque et demandez vos accès <strong>test</strong> puis <strong>production</strong> (identifiant marchand + clé marchande).</li>
                            <li>Renseignez les accès de test ci-contre, enregistrez, puis cliquez sur « Tester la configuration CMI ».</li>
                            <li>Passez un paiement de test depuis un compte patient avec une carte de test fournie par CMI.</li>
                            <li>Passez en <strong>Production</strong> : le site doit être en <code>https://</code> avec une adresse publique dans <code>APP_URL</code>, et l’IP du serveur doit être déclarée auprès du CMI.</li>
                        </ol>
                        <p class="field-hint" style="margin-top:12px;">Les solutions comme Cash Plus ou PayZone nécessitent un contrat et une intégration technique séparés ; la passerelle CMI couvre déjà les cartes marocaines et internationales (Visa, Mastercard).</p>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
