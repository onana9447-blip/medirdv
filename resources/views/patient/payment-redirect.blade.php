@extends('layouts.medical')

@section('title', 'Paiement sécurisé CMI | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <section class="panel gateway-panel" aria-labelledby="gateway-title">
            <div class="panel-body">
                <div class="gateway-spinner" aria-hidden="true"></div>
                <h1 id="gateway-title" class="gateway-title">Paiement sécurisé CMI</h1>
                <p class="gateway-text">Vous allez être redirigé vers la page de paiement du Centre Monétique Interbancaire pour régler <strong>{{ $fee }} MAD</strong>.</p>
                <p class="gateway-sub">Ne fermez pas cette page : vous serez ramené sur MediRendezVous une fois le paiement terminé.</p>

                <form method="POST" action="{{ $gatewayUrl }}" class="gateway-form" data-gateway-form>
                    @foreach($params as $name => $value)
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endforeach
                    <button class="btn btn-primary" type="submit">Continuer vers le paiement CMI</button>
                </form>

                <p class="gateway-secure">Connexion chiffrée — 3D Secure — Aucune donnée bancaire n’est stockée par MediRendezVous.</p>
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.querySelector('[data-gateway-form]');
    if (form) {
        window.requestAnimationFrame(function () {
            form.submit();
        });
    }
})();
</script>
@endpush
