@extends('layouts.medical')

@section('title', 'Rendez-vous — espace médecin | MediRendezVous')

@section('content')
@php
    $badges = [
        'pending' => ['En attente', 'badge-pending'],
        'confirmed' => ['Confirmé', 'badge-confirmed'],
        'completed' => ['Terminé', 'badge-completed'],
        'cancelled' => ['Annulé', 'badge-cancelled'],
    ];
    $now = now();
    $next = $upcoming->first();
    $hasToday = today()->gte($weekStart) && today()->lte($weekEnd);
    $showNow = $hasToday && $now->hour >= 8 && $now->hour < 15;
    $nowTop = round(($now->hour - 8) * 110 + ($now->minute / 60) * 110);
    $weekRange = $weekStart->copy()->locale('fr')->translatedFormat('j M').' – '.$weekEnd->copy()->locale('fr')->translatedFormat('j M');
@endphp

<div class="page-shell doc-shell">
    <div class="container">
        <section class="doc-hero" aria-labelledby="doc-hero-title">
            <div class="doc-hero-ghost" aria-hidden="true">Planning</div>
            <div class="doc-hero-main">
                <div class="doc-hero-id">
                    <span class="doc-hero-avatar" aria-hidden="true">
                        @if($doctor->photo_path)
                            <img src="{{ asset('storage/'.$doctor->photo_path) }}" alt="">
                        @else
                            {{ mb_strtoupper(mb_substr($doctor->user->name, 0, 1)) }}
                        @endif
                    </span>
                    <div>
                        <p class="doc-kicker">Espace médecin · {{ $doctor->specialty->name }}</p>
                        <h1 id="doc-hero-title">Bonjour, <em>{{ $doctor->user->name }}</em></h1>
                        <p class="doc-hero-sub">Votre planning de la semaine et les demandes à valider, en un coup d’œil.</p>
                    </div>
                </div>
                <div class="doc-hero-actions">
                    <a class="doc-hero-btn doc-hero-btn-ghost" href="{{ route('doctor.availability.edit') }}">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7.5V12l3 2"/></svg>
                        Mes disponibilités
                    </a>
                    <a class="doc-hero-btn doc-hero-btn-ghost" href="{{ route('profile.edit') }}">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4.5 20c.8-3.6 3.7-5.5 7.5-5.5s6.7 1.9 7.5 5.5"/></svg>
                        Mon profil
                    </a>
                    <a class="doc-hero-btn" href="{{ route('doctors.show', $doctor) }}">
                        Voir ma fiche publique
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </div>
            </div>

            <div class="doc-hero-next">
                <span class="doc-hero-next-label">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7.5V12l3 2"/></svg>
                    Prochain rendez-vous
                </span>
                @if($next)
                    <strong>{{ $next->patient->name }}</strong>
                    <span class="doc-hero-next-meta">
                        {{ ucfirst($next->starts_at->copy()->locale('fr')->translatedFormat('l j F')) }} · {{ $next->starts_at->format('H:i') }} – {{ $next->ends_at->format('H:i') }}
                        <span class="badge {{ $next->status === 'confirmed' ? 'badge-confirmed' : 'badge-pending' }}">{{ $badges[$next->status][0] ?? ucfirst($next->status) }}</span>
                    </span>
                @else
                    <span class="doc-hero-next-meta">Aucun rendez-vous à venir pour le moment.</span>
                @endif
            </div>

            <div class="doc-hero-stats">
                <div class="doc-stat is-accent">
                    <span class="doc-stat-label">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2.5"/><path d="M8 3.5v3M16 3.5v3M4 10h16"/></svg>
                        Aujourd’hui
                    </span>
                    <span class="doc-stat-value">{{ $todayAppointments->count() }}</span>
                    <span class="doc-stat-sub">consultations prévues</span>
                </div>
                <div class="doc-stat">
                    <span class="doc-stat-label">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3.5" y="5" width="17" height="15" rx="2.5"/><path d="M3.5 9.5h17M8 3.5v3M16 3.5v3"/></svg>
                        Cette semaine
                    </span>
                    <span class="doc-stat-value">{{ $weekAppointments->count() }}</span>
                    <span class="doc-stat-sub">rendez-vous planifiés</span>
                </div>
                <div class="doc-stat">
                    <span class="doc-stat-label">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7.5V12l3 2"/></svg>
                        En attente
                    </span>
                    <span class="doc-stat-value">{{ $pending }}</span>
                    <span class="doc-stat-sub">demandes à valider</span>
                </div>
                <div class="doc-stat">
                    <span class="doc-stat-label">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8.5" r="3.2"/><path d="M3.5 19c.6-3 2.8-4.8 5.5-4.8s4.9 1.8 5.5 4.8"/><circle cx="17" cy="9.5" r="2.4"/><path d="M16 14.6c2.3.2 4 1.6 4.5 4.1"/></svg>
                        Patients suivis
                    </span>
                    <span class="doc-stat-value">{{ $patients }}</span>
                    <span class="doc-stat-sub">patients au total</span>
                </div>
            </div>
        </section>

        <section class="doc-section" aria-labelledby="requests-title">
            <div class="doc-section-head">
                <div>
                    <p class="doc-kicker">À traiter</p>
                    <h2 id="requests-title">Demandes à valider <span class="doc-count">{{ $pendingRequests->count() }}</span></h2>
                </div>
                <p class="doc-section-note">Acceptez ou refusez les nouvelles demandes des patients.</p>
            </div>

            @if($pendingRequests->isNotEmpty())
                <div class="req-grid">
                    @foreach($pendingRequests as $a)
                        <article class="req-card">
                            <div class="req-top">
                                <span class="req-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($a->patient->name, 0, 1)) }}</span>
                                <div class="req-who">
                                    <strong>{{ $a->patient->name }}</strong>
                                    <span>{{ ucfirst($a->starts_at->copy()->locale('fr')->translatedFormat('l j F')) }} <span class="nowrap">· {{ $a->starts_at->format('H:i') }} – {{ $a->ends_at->format('H:i') }}</span></span>
                                </div>
                                <span class="badge badge-pending">En attente</span>
                            </div>
                            <p class="req-reason">
                                <span class="req-reason-label">Motif</span>
                                {{ $a->reason ?: 'Aucun motif précisé.' }}
                            </p>
                            <div class="req-actions">
                                <form method="POST" action="{{ route('doctor.appointments.status', $a) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="confirmed">
                                    <button class="btn btn-primary btn-sm" type="submit">
                                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                                        Accepter
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('doctor.appointments.status', $a) }}"
                                      data-confirm-title="Refuser la demande de rendez-vous ?"
                                      data-confirm="La demande de {{ $a->patient->name }} pour le {{ $a->starts_at->format('d/m/Y à H:i') }} sera annulée et le créneau redeviendra disponible. Le patient recevra un email pour l’en informer."
                                      data-confirm-ok="Refuser la demande"
                                      data-confirm-variant="danger">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button class="btn btn-outline-danger btn-sm" type="submit">Refuser</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="req-empty">
                    <span class="req-empty-icon" aria-hidden="true">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                    </span>
                    <span>Vous êtes à jour — aucune demande en attente.</span>
                </div>
            @endif
        </section>

        <section class="panel doc-cal" aria-labelledby="week-title">
            <div class="doc-cal-head">
                <div class="doc-cal-title">
                    <p class="doc-kicker">Planning hebdomadaire</p>
                    <div class="doc-cal-monthrow">
                        <h2 class="cal-month" id="week-title">{{ $weekStart->copy()->locale('fr')->translatedFormat('F Y') }}</h2>
                        <span class="doc-cal-range">Semaine du {{ $weekRange }}</span>
                    </div>
                </div>
                <div class="doc-cal-controls">
                    <div class="cal-nav-group">
                        <a class="icon-btn" href="{{ route('doctor.dashboard', ['date' => $weekStart->copy()->subWeek()->toDateString()]) }}" aria-label="Semaine précédente">
                            <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m14.5 6-6 6 6 6"/></svg>
                        </a>
                        <a class="btn btn-outline btn-sm" href="{{ route('doctor.dashboard', ['date' => today()->toDateString()]) }}">Aujourd’hui</a>
                        <a class="icon-btn" href="{{ route('doctor.dashboard', ['date' => $weekStart->copy()->addWeek()->toDateString()]) }}" aria-label="Semaine suivante">
                            <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9.5 6 6 6-6 6"/></svg>
                        </a>
                    </div>
                    <div class="cal-tools">
                        <form method="GET" action="{{ route('doctor.dashboard') }}">
                            <label class="sr-only" for="week-date">Aller à une date</label>
                            <input id="week-date" class="input" type="date" name="date" value="{{ request('date', today()->toDateString()) }}" data-auto-submit>
                            <noscript><button class="btn btn-outline btn-sm" type="submit">Afficher</button></noscript>
                        </form>
                    </div>
                </div>
            </div>

            <div class="cal-legend">
                <span><i class="cal-dot confirmed"></i>Confirmé</span>
                <span><i class="cal-dot pending"></i>En attente</span>
                <span><i class="cal-dot completed"></i>Terminé</span>
                <span class="cal-legend-hint">« Accepter » confirme directement une demande en attente.</span>
            </div>

            <div class="cal-scroll">
                <div class="cal-grid">
                    <div class="cal-head">Heure</div>
                    @for($d = $weekStart->copy(); $d->lte($weekEnd); $d->addDay())
                        <div class="cal-head {{ $d->isToday() ? 'is-today' : '' }}">
                            <small>{{ $d->copy()->locale('fr')->translatedFormat('l') }}</small>
                            <span class="day-num {{ $d->isToday() ? 'today' : '' }}">{{ $d->day }}</span>
                        </div>
                    @endfor

                    <div class="cal-times">
                        @for($h = 8; $h <= 14; $h++)
                            <span>{{ sprintf('%02d:00', $h) }}</span>
                        @endfor
                    </div>

                    @for($d = $weekStart->copy(); $d->lte($weekEnd); $d->addDay())
                        <div class="cal-col {{ $d->isToday() ? 'is-today' : '' }}">
                            @if($showNow && $d->isToday())
                                <span class="cal-now" style="top: {{ $nowTop }}px" aria-hidden="true"></span>
                            @endif
                            @foreach($weekAppointments->filter(fn($a) => $a->starts_at->isSameDay($d)) as $a)
                                @php
                                    $top = max(0, ($a->starts_at->hour - 8) * 110 + ($a->starts_at->minute / 60 * 110));
                                    [$statusLabel] = $badges[$a->status] ?? [ucfirst($a->status), 'badge-neutral'];
                                @endphp
                                <article class="cal-event {{ $a->status }}" style="top: {{ $top }}px">
                                    <span class="cal-event-status">{{ $statusLabel }}</span>
                                    <strong>{{ $a->patient->name }}</strong>
                                    <span class="cal-event-time">{{ $a->starts_at->format('H:i') }} – {{ $a->ends_at->format('H:i') }}</span>
                                    @if($a->status === 'pending')
                                        <form method="POST" action="{{ route('doctor.appointments.status', $a) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">
                                            <button class="btn btn-primary" type="submit">Accepter</button>
                                        </form>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </section>

        <section class="panel doc-agenda mt-20" aria-labelledby="upcoming-title">
            <div class="doc-agenda-head">
                <div>
                    <p class="doc-kicker">À venir</p>
                    <h2 id="upcoming-title">Prochains rendez-vous</h2>
                </div>
                <span class="doc-count-soft">{{ $upcoming->count() }} à venir</span>
            </div>
            @if($upcoming->isNotEmpty())
                <div class="agenda-list">
                    @foreach($upcoming as $a)
                        @php [$label, $badgeClass] = $badges[$a->status] ?? [ucfirst($a->status), 'badge-neutral']; @endphp
                        <article class="agenda-row">
                            <div class="agenda-when" aria-hidden="true">
                                <span class="agenda-day">{{ $a->starts_at->format('d') }}</span>
                                <span class="agenda-month">{{ $a->starts_at->copy()->locale('fr')->translatedFormat('M') }}</span>
                            </div>
                            <div class="agenda-time">
                                <strong>{{ $a->starts_at->format('H:i') }}</strong>
                                <span>– {{ $a->ends_at->format('H:i') }}</span>
                            </div>
                            <div class="agenda-who">
                                <span class="avatar agenda-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($a->patient->name, 0, 1)) }}</span>
                                <div>
                                    <strong>{{ $a->patient->name }}</strong>
                                    <span>{{ $a->reason ? Str::limit($a->reason, 80) : 'Aucun motif précisé' }}</span>
                                </div>
                            </div>
                            <div class="agenda-side">
                                <span class="badge {{ $badgeClass }}">{{ $label }}</span>
                                @if($a->status === 'pending')
                                    <form method="POST" action="{{ route('doctor.appointments.status', $a) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="confirmed">
                                        <button class="btn btn-primary btn-sm" type="submit">Confirmer</button>
                                    </form>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <span class="empty-icon" aria-hidden="true">
                        <svg class="icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="5" width="16" height="15" rx="2.5"/><path d="M8 3.5v3M16 3.5v3M4 10h16"/></svg>
                    </span>
                    <h3>Aucun rendez-vous à venir</h3>
                    <p>Les nouvelles demandes des patients apparaîtront ici et dans le planning de la semaine.</p>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-auto-submit]').forEach(function (input) {
    input.addEventListener('change', function () {
        if (input.value && input.form) input.form.submit();
    });
});
</script>
@endpush
