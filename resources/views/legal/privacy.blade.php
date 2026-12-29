@extends('layouts.medical')

@section('title', 'Politique de confidentialité | MediRendezVous')
@section('meta_description', 'Politique de confidentialité de MediRendezVous : données collectées, finalités, sécurité et droits des utilisateurs conformément à la loi marocaine 09-08.')

@section('content')
<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Politique de confidentialité</span>
        </nav>

        <div class="page-head">
            <div>
                <p class="eyebrow">Vos données personnelles</p>
                <h1 class="page-title">Politique de confidentialité</h1>
                <p class="page-sub">Comment MediRendezVous collecte, utilise et protège vos données personnelles et de santé.</p>
            </div>
        </div>

        <section class="panel" aria-labelledby="privacy-title">
            <div class="panel-head">
                <h2 id="privacy-title">Protection des données personnelles</h2>
            </div>
            <div class="panel-body legal-content">
                <h2>Engagement</h2>
                <p>MediRendezVous accorde une importance particulière à la confidentialité de vos données, en particulier de vos données de santé. La plateforme agit conformément à la loi marocaine n° 09-08 relative à la protection des personnes physiques à l’égard du traitement des données à caractère personnel et aux recommandations de la CNDP.</p>

                <h2>Données collectées</h2>
                <ul>
                    <li><strong>Compte utilisateur :</strong> nom, adresse email, numéro de téléphone et mot de passe chiffré.</li>
                    <li><strong>Profil patient :</strong> rendez-vous demandés, motif de consultation renseigné, historique des paiements et avis déposés.</li>
                    <li><strong>Profil médecin :</strong> spécialité, adresse du cabinet, bio, tarif, expérience et disponibilités.</li>
                    <li><strong>Données techniques :</strong> journaux de connexion strictement nécessaires à la sécurité et au bon fonctionnement du service.</li>
                </ul>

                <h2>Finalités du traitement</h2>
                <ul>
                    <li>Créer et sécuriser votre compte utilisateur.</li>
                    <li>Permettre la prise, la confirmation, l’annulation et le suivi des rendez-vous.</li>
                    <li>Envoyer les emails de confirmation ou d’annulation liés à vos rendez-vous.</li>
                    <li>Gérer les avis et la notation des praticiens.</li>
                    <li>Assurer la sécurité, la prévention des abus et l’amélioration du service.</li>
                </ul>

                <h2>Données bancaires</h2>
                <p>MediRendezVous ne conserve aucune donnée bancaire complète (numéro de carte, date d’expiration, code de sécurité). Lorsque le paiement en ligne est activé avec un prestataire de paiement sécurisé, les données de carte sont traitées directement par ce prestataire.</p>

                <h2>Durée de conservation</h2>
                <p>Vos données sont conservées pendant toute la durée de votre compte, puis archivées ou supprimées dans les délais légaux applicables. Les données liées aux rendez-vous et aux avis peuvent être conservées plus longtemps lorsque la loi l’exige ou pour la gestion des litiges.</p>

                <h2>Partage des données</h2>
                <p>Vos données ne sont jamais vendues. Elles sont accessibles aux seules personnes concernées : vous-même, le médecin choisi pour votre rendez-vous et les administrateurs habilités de la plateforme. Certains prestataires techniques (hébergement, envoi d’emails) peuvent traiter les données pour le compte de MediRendezVous dans le respect de la confidentialité.</p>

                <h2>Sécurité</h2>
                <p>MediRendezVous applique des mesures techniques et organisationnelles adaptées : mots de passe chiffrés, contrôle d’accès par rôle, protection des formulaires, journalisation des erreurs et connexions sécurisées. Aucun système n’étant totalement infaillible, nous vous invitons à utiliser un mot de passe unique et à nous signaler toute activité suspecte.</p>

                <h2>Vos droits</h2>
                <p>Conformément à la loi n° 09-08, vous disposez d’un droit d’accès, de rectification, d’opposition et de suppression de vos données. Vous pouvez exercer ces droits depuis votre espace personnel ou en nous contactant :</p>
                <ul>
                    <li><strong>WhatsApp :</strong> <a href="https://wa.me/212702938680" target="_blank" rel="noopener noreferrer">+212 702 938 680</a></li>
                    <li><strong>Depuis votre compte :</strong> rubrique « Mon profil » pour modifier vos informations ou supprimer votre compte.</li>
                </ul>
                <p>Vous pouvez également adresser une réclamation à la Commission Nationale de contrôle de la protection des Données à caractère Personnel (CNDP).</p>

                <h2>Cookies</h2>
                <p>La plateforme utilise uniquement les cookies strictement nécessaires à son fonctionnement (session de connexion et protection des formulaires). Aucun cookie publicitaire n’est utilisé.</p>

                <h2>Modification de cette politique</h2>
                <p>Cette politique peut être mise à jour pour refléter les évolutions du service ou de la réglementation. La date de dernière mise à jour est indiquée ci-dessous.</p>

                <p class="legal-updated">Dernière mise à jour : {{ date('Y') }} — Voir aussi nos <a href="{{ route('legal.mentions') }}">mentions légales</a>.</p>
            </div>
        </section>
    </div>
</div>
@endsection
