@extends('layouts.medical')

@section('title', 'Mentions légales | MediRendezVous')
@section('meta_description', 'Mentions légales de MediRendezVous, plateforme de prise de rendez-vous médicaux à Casablanca.')

@section('content')
<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('home') }}">Accueil</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Mentions légales</span>
        </nav>

        <div class="page-head">
            <div>
                <p class="eyebrow">Informations légales</p>
                <h1 class="page-title">Mentions légales</h1>
                <p class="page-sub">Informations relatives à l’éditeur et à l’utilisation de la plateforme MediRendezVous.</p>
            </div>
        </div>

        <section class="panel" aria-labelledby="mentions-title">
            <div class="panel-head">
                <h2 id="mentions-title">Éditeur de la plateforme</h2>
            </div>
            <div class="panel-body legal-content">
                <h2>Présentation</h2>
                <p>MediRendezVous est une plateforme numérique de prise de rendez-vous médicaux éditée à Casablanca, Maroc. Elle permet aux patients de rechercher des praticiens, de consulter leurs disponibilités et d’envoyer des demandes de rendez-vous en ligne, et aux médecins de gérer leur planning et leurs disponibilités.</p>

                <h2>Éditeur</h2>
                <ul>
                    <li><strong>Nom :</strong> MediRendezVous</li>
                    <li><strong>Activité :</strong> services numériques de prise de rendez-vous médicaux</li>
                    <li><strong>Siège :</strong> Casablanca, Maroc</li>
                    <li><strong>Contact :</strong> <a href="https://wa.me/212702938680" target="_blank" rel="noopener noreferrer">WhatsApp : +212 702 938 680</a></li>
                    <li><strong>Responsable de la publication :</strong> l’équipe MediRendezVous</li>
                </ul>

                <h2>Hébergement</h2>
                <p>La plateforme est hébergée sur une infrastructure mutualisée sécurisée. Les coordonnées de l’hébergeur peuvent être communiquées sur demande auprès de l’éditeur.</p>

                <h2>Propriété intellectuelle</h2>
                <p>L’ensemble des éléments de la plateforme (marque, identité visuelle, textes, interfaces, code et bases de données) est la propriété exclusive de MediRendezVous ou de ses partenaires. Toute reproduction, représentation, modification ou exploitation non autorisée est interdite.</p>

                <h2>Nature du service</h2>
                <p>MediRendezVous est un outil de mise en relation et de gestion de rendez-vous. La plateforme ne fournit aucun acte médical, aucun diagnostic et aucun traitement. Les informations publiées sur les fiches praticiens sont fournies par les médecins et relèvent de leur responsabilité.</p>
                <p>En cas d’urgence médicale, contactez immédiatement le SAMU au <strong>141</strong> ou rendez-vous aux urgences les plus proches.</p>

                <h2>Responsabilité</h2>
                <p>MediRendezVous met en œuvre les moyens raisonnables pour assurer l’exactitude des disponibilités affichées et le bon fonctionnement du service. La plateforme ne saurait être tenue responsable des indisponibilités temporaires, des erreurs de saisie ou des décisions médicales prises par les praticiens et les patients.</p>

                <h2>Liens externes</h2>
                <p>La plateforme peut contenir des liens vers des services tiers (par exemple WhatsApp). MediRendezVous n’exerce aucun contrôle sur ces services et décline toute responsabilité quant à leur contenu ou à leurs politiques.</p>

                <h2>Droit applicable</h2>
                <p>Les présentes mentions légales sont soumises au droit marocain. En cas de litige, les tribunaux compétents de Casablanca seront seuls saisis.</p>

                <p class="legal-updated">Dernière mise à jour : {{ date('Y') }} — Voir aussi notre <a href="{{ route('legal.privacy') }}">politique de confidentialité</a>.</p>
            </div>
        </section>
    </div>
</div>
@endsection
