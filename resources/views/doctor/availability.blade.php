@extends('layouts.medical')

@section('title', 'Mes disponibilités | Espace médecin | MediRendezVous')

@section('content')
<div class="page-shell">
    <div class="container">
        <nav class="breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('doctor.dashboard') }}">Espace médecin</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Disponibilités</span>
        </nav>

        <div class="page-head">
            <div>
                <p class="eyebrow">Espace médecin</p>
                <h1 class="page-title">Mes disponibilités</h1>
                <p class="page-sub">Définissez vos jours et horaires de consultation : les créneaux proposés aux patients sont recalculés automatiquement.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="{{ route('doctor.dashboard') }}">&larr; Mon planning</a>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-error" role="alert" style="margin-bottom:16px;">
                <ul class="alert-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="admin-form admin-form-wide">
            <section class="panel">
                <div class="panel-head">
                    <h2>Horaires hebdomadaires</h2>
                    <span class="count">Semaine type</span>
                </div>
                <div class="panel-body">
                    <div class="alert alert-info" style="margin-bottom:18px;">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.5v.5"/></svg>
                        <span>Les rendez-vous déjà confirmés ne sont pas annulés. Vos nouveaux horaires s’appliquent immédiatement aux nouvelles demandes.</span>
                    </div>

                    <form class="stack-form" method="POST" action="{{ route('doctor.availability.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="avail-list">
                            @foreach($days as $day => $label)
                                @php
                                    $available = (bool) old("days.$day.available", $schedule[$day]['is_available']);
                                @endphp
                                <div class="avail-row {{ $available ? '' : 'is-off' }}" data-avail-row="{{ $day }}">
                                    <label class="check-field avail-day" for="avail-{{ $day }}">
                                        <input id="avail-{{ $day }}" type="checkbox" name="days[{{ $day }}][available]" value="1" data-day-toggle="{{ $day }}" @checked($available)>
                                        <span><strong>{{ $label }}</strong></span>
                                    </label>
                                    <div class="avail-times" data-day-fields="{{ $day }}">
                                        <div class="field">
                                            <label for="start-{{ $day }}">Début</label>
                                            <input id="start-{{ $day }}" class="input @error('days.'.$day.'.start_time') is-invalid @enderror" type="time" name="days[{{ $day }}][start_time]" value="{{ old("days.$day.start_time", $schedule[$day]['start_time']) }}" step="300">
                                        </div>
                                        <span class="avail-sep" aria-hidden="true">→</span>
                                        <div class="field">
                                            <label for="end-{{ $day }}">Fin</label>
                                            <input id="end-{{ $day }}" class="input @error('days.'.$day.'.end_time') is-invalid @enderror" type="time" name="days[{{ $day }}][end_time]" value="{{ old("days.$day.end_time", $schedule[$day]['end_time']) }}" step="300">
                                        </div>
                                        <div class="field">
                                            <label for="dur-{{ $day }}">Durée d’un créneau</label>
                                            <select id="dur-{{ $day }}" class="select @error('days.'.$day.'.slot_duration') is-invalid @enderror" name="days[{{ $day }}][slot_duration]">
                                                @foreach($durations as $duration)
                                                    <option value="{{ $duration }}" @selected((int) old("days.$day.slot_duration", $schedule[$day]['slot_duration']) === $duration)>{{ $duration }} min</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="form-actions">
                            <button class="btn btn-primary" type="submit">Enregistrer mes disponibilités</button>
                            <a class="btn btn-outline" href="{{ route('doctor.dashboard') }}">Annuler</a>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    document.querySelectorAll('[data-day-toggle]').forEach(function (checkbox) {
        var day = checkbox.getAttribute('data-day-toggle');
        var row = document.querySelector('[data-avail-row="' + day + '"]');
        var fields = document.querySelector('[data-day-fields="' + day + '"]');
        if (!row || !fields) return;
        var sync = function () {
            row.classList.toggle('is-off', !checkbox.checked);
            fields.querySelectorAll('input, select').forEach(function (el) {
                el.disabled = !checkbox.checked;
            });
        };
        checkbox.addEventListener('change', sync);
        sync();
    });
})();
</script>
@endpush
